$(function(e)  {
  // call login button
  $('#login_btn').click(do_login);
});

function do_login(e) {
  e.preventDefault();
  $('#login_error').text('');

  var csrf_token = $('meta[name="csrf-token"]').attr('content');

  $.ajax({
    type: 'POST',
    url: '/proclogin',
    dataType: 'JSON',
    data: {_token: csrf_token, login_email: $('#login_email').val(), login_password: $('#login_password').val()},
    success: login_success,
    error:  login_error
  })
}

function login_success(res) {
  alert(res);
}

function login_error(xhr, status, errors)  {
  response = $.parseJSON(xhr.responseText);
  display_error('red', response.message)
}

function display_error(color, text) {
  var error = $('#login_error');
  error.text('');
  error.css({color: color});
  error.text(text);
}
