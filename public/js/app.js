$(function () {
  $.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
  });
});

window.toast = function (msg, type) {
  var t = $('<div class="toast-notif toast-' + type + '">' + msg + '</div>');
  $('body').append(t);
  setTimeout(function () { t.addClass('show'); }, 10);
  setTimeout(function () {
    t.removeClass('show');
    setTimeout(function () { t.remove(); }, 300);
  }, 3000);
};
