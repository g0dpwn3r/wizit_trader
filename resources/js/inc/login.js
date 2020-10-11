function do_login(e) {
  e.preventDefault();
  $('#login_error').text('');

  var csrf_token = $('meta[name="csrf-token"]').attr('content');

  $.ajax({
    type: 'POST',
    url: '/proclogin',
    data: {_token: csrf_token, login_email: $('#login_email').val(), login_password: $('#login_password').val()},
    error:  login_error
  })

  return false;
}

function login_error(xhr, status, errors)  {
  response = $.parseJSON(xhr.responseText);
  display_login_error('red', response.message)
}

function display_login_error(color, text) {
  var error = $('#login_error');
  error.text('');
  error.css({color: color});
  error.text(text);
}
