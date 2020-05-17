require('./bootstrap');

var checkValues = new Array(false, false);

$(function(){
  //Clear form data on load
  $('.form-controll').val('');
  //login form
  $('#login_form').submit(login_form);

  //Register form
  $('#reg_email').blur(reg_check_email);
  $('#reg_password').blur(reg_check_password);
  $('#register_form').submit(register_form);
});

function login_form(e) {
  e.preventDefault();
  var email = $('#login_email').val();
  var password = $('#login_password').val();
  var csrf_token = $('meta[name="csrf-token"]').attr('content');
  var data = {"_token": csrf_token, 'login_email': email, 'login_password': password};
  $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': csrf_token
      }
  });
  $.ajax({
    url: '/proclogin',
    type: 'POST',
    data: data,
    dataType: 'JSON',
    success: function(response) {
      if(checkData(response.data) == true) {
        window.location.replace('app.dev');
      } else {
        displayLoginError('red', 'Error login was invalid !');
      }
    },
    error: function(error) {
      displayLoginError('red', error.data);
    }
  });
}

function reg_check_email()  {
  var email = $('#reg_email').val();
  var csrf_token = $('meta[name="csrf-token"]').attr('content');
  var data = {'_token': csrf_token, 'reg_email': email};

  $.ajaxSetup({
      headers: {
          'X-CSRF-TOKEN': csrf_token
      }
  });

  $.ajax({
    url: '/procregister/checkemail',
    type: 'POST',
    data: data,
    success: function(response) {
      if(checkData(response) == true)  {
        displayRegError('green', 'Email available !');
        checkValues[0] = true;
      } else {
        displayRegError('red', 'Email not available !');
        checkValues[0] = false;
      }
    },
    error: function(error) {
      displayRegError('red', error.data)
      checkValues[0] = false;
    }
  });
}

function reg_check_password()  {
  var password  = $('#reg_password').val();
  if(password.length > 6) {
    if(reg_check_password_strength(password) > 2) {
      displayRegError('green', 'password is valid');
      checkValues[1] = true;
    } else {
      displayRegError('red', 'password is not valid');
      checkValues[1] = false;
    }
  } else {
    displayRegError('red', 'password is not valid');
    checkValues[1] = false;
  }
}

function register_form(e)  {
  e.preventDefault();
  var email = $('#reg_email').val();
  var password = $('#reg_password').val();
  var csrf_token = $('meta[name="csrf-token"]').attr('content');
  var data = {"_token": csrf_token, 'reg_email': email, 'reg_password': password};
  if(checkValues.every(function(r)  {
    return r == true;
  })) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrf_token
        }
    });
    $.ajax({
      url: '/procregister',
      type: 'POST',
      data: data,
      success: function(response) {
        if(checkData(response) == true) {
          alert('Congratulations you are now registered !');
          window.location.replace("https://localhost");
        } else {
          displayRegError('red', 'Registration failed !');
        }
      },
      error: function(error) {
        displayRegError('red', error.data);
      }
    });
  } else {
    displayRegError('red', 'You didn\'t fill in  all the fields');
  }
}

function reg_check_password_strength(password)  {
  var strength = 0
  if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) strength += 1
  if (password.match(/([a-zA-Z])/) && password.match(/([0-9])/)) strength += 1
  if (password.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) strength += 1
  if (password.match(/(.*[!,%,&,@,#,$,^,*,?,_,~].*[!,%,&,@,#,$,^,*,?,_,~])/)) strength += 1

  return strength;

}

function displayRegError(color, string) {
  $('#register_error').css({'color': color});
  $('#register_error').text(string);
}

function displayLoginError(color, string) {
  $('#login_error').css({'color': color});
  $('#login_error').text(string);
}

function checkData(response)  {
  if(response.data == 'success')  {
    return true;
  } else {
    return false;
  }
}
