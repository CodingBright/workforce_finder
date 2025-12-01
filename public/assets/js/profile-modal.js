// profile-modal.js
$.ajaxSetup({        // send the CSRF token with every jQuery request
    headers: { 'X-CSRF-TOKEN': $('meta[name=csrf-token]').attr('content') }
});

// When the modal is about to open …
$('#exampleModal').on('show.bs.modal', function (e) {
    const btn      = $(e.relatedTarget);          // which button launched it
    const section  = btn.attr('id') === 'editDetailsBtn' ? 'details' : 'about';
    const url      = `/profile/modal/${section}`; // returns the right fragment
    const $content = $(this).find('.modal-content');

    $content.html('<div class="p-5 text-center">Loading…</div>'); // tiny spinner
    $content.load(url);             // swap header + body in one go
});
