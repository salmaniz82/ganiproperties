<?= view('store.partials.global-footer', ['data' => $data, 'activePage' => request()->path() === '/' ? 'home' : request()->segment(1)])->render() ?>
