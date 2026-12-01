<?= view('store.partials.global-header', ['data' => $data, 'activePage' => request()->path() === '/' ? 'home' : request()->segment(1)])->render() ?>
