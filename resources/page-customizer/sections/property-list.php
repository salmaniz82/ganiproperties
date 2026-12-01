<?= view('store.sections.property-list', ['data' => $data, ...app(\App\Services\HomePropertyData::class)->get(request())])->render() ?>
