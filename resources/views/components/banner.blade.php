<nav id='nav' class='navbar-nav row'>
  <ul id='nav_list' class='navbar-nav col-offset-3'>
    <li id='nav_home' class='nav-item col-3'>Home</li>
    <li id='nav_search' class='nav-item col-3'>Search</li>
    <li id='nav_buy' class='nav-item col-3'>Buy</li>
    <li id='nav_sell' class='nav-item col-3'>Sell</li>
  </ul>
  <div id='login' class='row'>
      <form id='login_form'>
        <label for='email'>Email: <input class='form-controll' type='text' id='login_email' name='login_email'/></label>
        <label for='password'>Password: <input class='form-controll' type='password' id='login_password' name='login_password'/></label>
      </tr>
        <button type='submit' id='login_btn'><i class="fas fa-sign-in-alt col-3"></i></button>
        <meta name="csrf-token" content="{{ csrf_token() }}">
      </tr>
      </form>
      <div id='register_forgot_password' class='col-12'>
        <a href={{url('register')}} id='register_link'>Register</a>
        <a href={{url('forgot_password')}} id='forgot_password'>Forgot password</a>
        <p id='login_error'></p>
      </div>
  </div>
</nav>
