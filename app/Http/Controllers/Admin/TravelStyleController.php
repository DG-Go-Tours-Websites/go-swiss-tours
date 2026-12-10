<?php

namespace App\Http\Controllers\Admin;

use App\Models\TravelStyle;
use Illuminate\Http\Request;

/** Admin > Travel styles: Slow, Scenic, Luxury... Packages are ticked into styles on the package form. */
class TravelStyleController extends TaxonomyController
{
    protected string $model = TravelStyle::class;

    protected string $routeBase = 'admin.travel-styles';

    protected string $label = 'Travel style';

    protected array $extra = ['tagline', 'highlights'];

    protected ?string $packagePicker = 'members';

    public function edit(TravelStyle $travelStyle) { return $this->form($travelStyle); }

    public function update(Request $request, TravelStyle $travelStyle) { return $this->update_($request, $travelStyle); }

    /** The packages stay. Their link to the style is kept, so restoring it from the Trash brings it back. */
    public function destroy(TravelStyle $travelStyle)
    {
        $travelStyle->delete();

        return redirect()->route($this->routeBase.'.index')->with('status', 'Travel style moved to the Trash.');
    }
}
