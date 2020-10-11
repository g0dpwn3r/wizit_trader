<nav id='nav' class='navbar-nav row'>
  <ul id='nav_list' class='navbar-nav col-offset-3'>
    <li id='nav_home' class='nav-item col-3'>Home</li>
    <li id='nav_search' class='nav-item col-3'>Search</li>
    <li id='nav_buy' class='nav-item col-3'>Buy</li>
    <li id='nav_sell' class='nav-item col-3'>Sell</li>
  </ul>
  <div id='login' class='row'>
    {!! Form::open(array('id' => 'login_form'))  !!}
      {!!  Form::label('login_email', 'Email:')  !!}
      {!!  Form::text('login_email', 'email@example.com', array('id' => 'login_email', 'class' => 'form-controll', 'type' => 'email')) !!}
      {!!  Form::label('login_password', 'Password:') !!}
      {!!  Form::password('login_password', array('id' => 'login_password', 'class' => 'form-controll')) !!}
    </tr>

      {!!  Form::label('login_remember', 'Remember me !') !!}
      {!!  Form::checkbox('login_remember', '', false, array('id' => 'login_remember', 'class' => 'form-controll')) !!}

    <button type='submit' id='login_btn'><i class="fas fa-sign-in-alt col-3"></i></button>

      {!!  Form::token() !!}
      {!!  Form::close() !!}

    <div id='register_forgot_password' class='col-12'>
      <a href={{url('register')}} id='register_link'>Register</a>
      <a href={{url('forgot_password')}} id='forgot_password'>Forgot password</a>
      <p id='login_error'></p>
    </div>
  </div>
</nav>
