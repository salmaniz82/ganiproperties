<?= view('store.sections.property-filter', app(\App\Services\HomePropertyData::class)->get(request()))->render() ?>
