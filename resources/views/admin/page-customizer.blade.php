<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow, noarchive, nosnippet, noimageindex">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Page customizer | {{ $page->title }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('customizer/customizer.css') }}?v={{ filemtime(public_path('customizer/customizer.css')) }}">
</head>
<body>
  @php
    $base = $base ?? null;
    $customizerRoute = function ($action) use ($page, $base) {
        return isset($base) ? $base.'/'.match ($action) { 'save' => 'template', 'discard' => 'draft', default => $action } : route('admin.pages.customizer.'.$action, $page);
    };
  @endphp
  <div class="customizer-shell" data-schema-url="{{ $customizerRoute('schema') }}" data-template-url="{{ $customizerRoute('template') }}" data-save-url="{{ $customizerRoute('save') }}" data-publish-url="{{ $customizerRoute('publish') }}" data-revisions-url="{{ $customizerRoute('revisions') }}" data-restore-url="{{ $customizerRoute('restore') }}" data-discard-url="{{ $customizerRoute('discard') }}" data-upload-url="{{ $customizerRoute('upload') }}" data-preview-url="{{ $customizerRoute('preview') }}">
    <aside class="sidebar">
      <header>
        <div>
          <strong>{{ $page->title }}</strong>
          <span id="draftStatus">Loading page state...</span>
        </div>
        <button id="versionsButton" type="button">Versions</button>
      </header>
      <div class="workflow-actions">
        <button id="saveButton" type="button">Save draft</button>
        <button id="publishButton" type="button" disabled>Publish</button>
      </div>
      <nav id="sectionList" class="section-list" aria-label="Sections"></nav>
      <div class="add-section-wrap" @if(isset($component)) hidden @endif>
        <button id="addSectionButton" class="add-section-button" type="button">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5.5v13M5.5 12h13" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/></svg>
          <span>Add section</span>
        </button>
        <div id="addSectionMenu" class="add-section-menu" hidden></div>
      </div>
      <a class="add-section-button" href="{{ isset($component) ? route('admin.site.index') : route('admin.pages.edit', $page) }}">{{ isset($component) ? 'Back to Global Layout' : 'Back to page settings' }}</a>
    </aside>
    <main class="editor">
      <section id="editPanel" class="panel" aria-hidden="true">
        <div class="panel-head">
          <div>
            <strong id="activeName">Section</strong>
            <span id="saveState">All changes saved</span>
          </div>
          <button id="closePanel" class="icon-button close-button" type="button" aria-label="Close editor">&times;</button>
        </div>
        <div id="fields" class="fields"></div>
      </section>
      <section class="preview-wrap">
        <div class="preview-bar">
          <span id="previewLabel">Published preview</span>
          <div class="preview-links">
            <a id="draftPreviewLink" href="{{ $customizerRoute('preview') }}" target="_blank" rel="noopener" hidden>Preview draft</a>
            <a href="{{ $page->slug === 'home' ? route('home') : route('pages.show', $page->slug) }}" target="_blank" rel="noopener">Open public page</a>
          </div>
        </div>
        <iframe id="preview" src="{{ $customizerRoute('preview') }}?preview_ts={{ time() }}" title="Page preview"></iframe>
      </section>
    </main>
  </div>
  <dialog id="versionsDialog" class="versions-dialog">
    <div class="versions-card">
      <header>
        <div><strong>Published versions</strong><span>Restore a previous public version into the draft editor.</span></div>
        <button id="closeVersionsButton" class="icon-button" type="button" aria-label="Close versions">&times;</button>
      </header>
      <div id="versionList" class="version-list"></div>
      <footer>
        <button id="discardDraftButton" type="button" hidden>Discard current draft</button>
        <button id="closeVersionsFooterButton" type="button">Close</button>
      </footer>
    </div>
  </dialog>
  <script src="{{ asset('customizer/vendor/Sortable.min.js') }}?v={{ filemtime(public_path('customizer/vendor/Sortable.min.js')) }}"></script>
  <script src="{{ asset('customizer/customizer.js') }}?v={{ filemtime(public_path('customizer/customizer.js')) }}"></script>
</body>
</html>
