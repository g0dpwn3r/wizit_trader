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
