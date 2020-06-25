$(function(e)  {
  // call login button
  $('#login_btn').click(do_login);
  // call registration email check
  $('#reg_email').blur(check_email);
  // call password validation
  $('#reg_password').blur(check_password);
  //call registration submit
  $('#register_btn').submit(register);

});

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

function do_register(e) {
  e.preventDefault();
  $('#register_error').text('');

  var csrf_token = $('meta[name="csrf-token"]').attr('content');

  $.ajax({
    type: 'POST',
    url: '/procregister',
    data: {_token: csrf_token, reg_email: $('#reg_email').val(), reg_password: $('#reg_password').val()},
    error: register_error
  });
}

function check_email(e) {
  e.preventDefault();
  $('#register_error').text('');

  var csrf_token = $('meta[name="csrf-token"]').attr('content');

  $.ajax({
    type: 'POST',
    url: '/procregister/checkemail',
    data: {_token: csrf_token, reg_email: $('#reg_email').val()},
    success: register_success,
    error: register_error
  });
}

function check_password() {
  $.ajax({
    type: 'POST',
    url: '/procregister/checkpassword',
    data: {_token: csrf_token, reg_email: $('#reg_password').val()},
    success: register_success,
    error: register_error
  });
}

function register() {
  function check_password() {
    $.ajax({
      type: 'POST',
      url: '/procregister',
      data: {_token: csrf_token, reg_email: $('#reg_password').val(), reg_password: $('#reg_password').val()},
      success: register_success,
      error: register_error
    });
  }
}

function register_success(data) {
  response = $.parseJSON(data);
  if(!response.data)  {
    display_register_error('red', response.data);
  } else {
    display_register_error('green', response.data);
  }
}

function register_error(xhr, status, errors)  {
  response = $.parseJSON(xhr.responseText);
  display_register_error('red', response.message)
}

function display_register_error(color, text) {
  var error = $('#register_error');
  error.text('');
  error.css({color: color});
  error.text(text);
}
