<?php

namespace App\Services\Security;

use App\Models\AdminPasskey;
use App\Models\AdminUser;
use App\Models\Setting;
use ParagonIE\ConstantTime\Base64UrlSafe;
use Symfony\Component\Serializer\Encoder\JsonEncode;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Webauthn\AttestationStatement\AttestationStatementSupportManager;
use Webauthn\AttestationStatement\NoneAttestationStatementSupport;
use Webauthn\AuthenticatorAssertionResponse;
use Webauthn\AuthenticatorAssertionResponseValidator;
use Webauthn\AuthenticatorAttestationResponse;
use Webauthn\AuthenticatorAttestationResponseValidator;
use Webauthn\AuthenticatorSelectionCriteria;
use Webauthn\CeremonyStep\CeremonyStepManagerFactory;
use Webauthn\CredentialRecord;
use Webauthn\Denormalizer\WebauthnSerializerFactory;
use Webauthn\PublicKeyCredential;
use Webauthn\PublicKeyCredentialCreationOptions;
use Webauthn\PublicKeyCredentialDescriptor;
use Webauthn\PublicKeyCredentialParameters;
use Webauthn\PublicKeyCredentialRequestOptions;
use Webauthn\PublicKeyCredentialRpEntity;
use Webauthn\PublicKeyCredentialUserEntity;

/**
 * Passkeys (WebAuthn) for the admin login, built on web-auth/webauthn-lib. Passkeys are discoverable credentials with user
 * verification required (fingerprint, face or device PIN), so signing in with one counts as two factors and skips the 2FA code.
 * Attestation is "none" (we only need the public key, not proof of the device model).
 */
class Passkeys
{
    private SerializerInterface $serializer;

    private CeremonyStepManagerFactory $ceremonies;

    public function __construct()
    {
        $this->serializer = (new WebauthnSerializerFactory(AttestationStatementSupportManager::create([new NoneAttestationStatementSupport()])))->create();
        $this->ceremonies = new CeremonyStepManagerFactory();
        $this->ceremonies->setSecuredRelyingPartyId(['localhost']); // browsers allow passkeys over http only on localhost
    }

    public function supported(): bool
    {
        return class_exists(PublicKeyCredential::class);
    }

    private function rp(string $host): PublicKeyCredentialRpEntity
    {
        return PublicKeyCredentialRpEntity::create((string) Setting::get('brand_name', config('app.name')), $host);
    }

    private function toJson(object $o): string
    {
        return $this->serializer->serialize($o, 'json', [AbstractObjectNormalizer::SKIP_NULL_VALUES => true, JsonEncode::OPTIONS => JSON_THROW_ON_ERROR]);
    }

    /** @return array{json: string, options: array} options JSON for navigator.credentials.create() + the stored copy */
    public function creationOptions(AdminUser $user, string $host): array
    {
        $options = PublicKeyCredentialCreationOptions::create(
            $this->rp($host),
            PublicKeyCredentialUserEntity::create($user->email, hash('sha256', 'gst-admin-'.$user->id, true), $user->name),
            random_bytes(32),
            [PublicKeyCredentialParameters::createPk(-7), PublicKeyCredentialParameters::createPk(-257)], // ES256, RS256
            AuthenticatorSelectionCriteria::create(null, AuthenticatorSelectionCriteria::USER_VERIFICATION_REQUIREMENT_REQUIRED, AuthenticatorSelectionCriteria::RESIDENT_KEY_REQUIREMENT_REQUIRED),
            PublicKeyCredentialCreationOptions::ATTESTATION_CONVEYANCE_PREFERENCE_NONE,
            $user->passkeys->map(fn (AdminPasskey $p) => PublicKeyCredentialDescriptor::create('public-key', Base64UrlSafe::decodeNoPadding($p->credential_id)))->all(),
            60000,
        );
        $json = $this->toJson($options);

        return ['json' => $json, 'options' => json_decode($json, true)];
    }

    public function storeNew(AdminUser $user, string $name, string $credentialJson, string $optionsJson, string $host): AdminPasskey
    {
        $credential = $this->serializer->deserialize($credentialJson, PublicKeyCredential::class, 'json');
        $response = $credential->response;
        if (! $response instanceof AuthenticatorAttestationResponse) {
            throw new \RuntimeException('That was not a passkey registration.');
        }
        $options = $this->serializer->deserialize($optionsJson, PublicKeyCredentialCreationOptions::class, 'json');
        $record = AuthenticatorAttestationResponseValidator::create($this->ceremonies->creationCeremony())->check($response, $options, $host);

        return $user->passkeys()->create([
            'name' => $name,
            'credential_id' => Base64UrlSafe::encodeUnpadded($record->publicKeyCredentialId),
            'record' => $this->toJson($record),
        ]);
    }

    /** @return array{json: string, options: array} options for navigator.credentials.get() (any passkey on the device may answer) */
    public function requestOptions(string $host): array
    {
        $options = PublicKeyCredentialRequestOptions::create(random_bytes(32), $host, [], PublicKeyCredentialRequestOptions::USER_VERIFICATION_REQUIREMENT_REQUIRED, 60000);
        $json = $this->toJson($options);

        return ['json' => $json, 'options' => json_decode($json, true)];
    }

    /** Verifies the browser's answer; returns the passkey's owner or null (nothing is revealed about why). */
    public function verifyLogin(string $credentialJson, string $optionsJson, string $host): ?AdminUser
    {
        try {
            $credential = $this->serializer->deserialize($credentialJson, PublicKeyCredential::class, 'json');
            $response = $credential->response;
            if (! $response instanceof AuthenticatorAssertionResponse) {
                return null;
            }
            $passkey = AdminPasskey::where('credential_id', Base64UrlSafe::encodeUnpadded($credential->rawId))->first();
            if (! $passkey) {
                return null;
            }
            $record = $this->serializer->deserialize($passkey->record, CredentialRecord::class, 'json');
            $options = $this->serializer->deserialize($optionsJson, PublicKeyCredentialRequestOptions::class, 'json');
            $updated = AuthenticatorAssertionResponseValidator::create($this->ceremonies->requestCeremony())
                ->check($record, $response, $options, $host, $record->userHandle);
            $passkey->forceFill(['record' => $this->toJson($updated), 'last_used_at' => now()])->save(); // keeps the signature counter current

            return $passkey->user;
        } catch (\Throwable) {
            return null;
        }
    }
}
