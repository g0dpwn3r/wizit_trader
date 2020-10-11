<nav id='nav' class='navbar-nav'>
  <div class='row'>
    <h1 id='title' class='col-md-4 offset-md-4'>{{ $title }}</h1>
    <div id='login' class='col-md-4 pull-right'>
      {!! Form::open(array('id' => 'login_form', 'class' => 'col-md-12'))  !!}
        <div class='form-group'>
          {!!  Form::label('login_email', 'Email:')  !!}
          {!!  Form::text('login_email', 'email@example.com', array('id' => 'login_email', 'class' => 'form-controll', 'type' => 'email')) !!}
          {!!  Form::label('login_password', 'Password:') !!}
          {!!  Form::password('login_password', array('id' => 'login_password', 'class' => 'form-controll')) !!}
        </tr>
          <button type='submit' id='login_btn'><i class="fas fa-sign-in-alt col-3"></i></button>
          {!!  Form::label('login_remember', 'Remember me !') !!}
          {!!  Form::checkbox('login_remember', '', false, array('id' => 'login_remember', 'class' => 'form-controll')) !!}
        </div>


        {!!  Form::token() !!}
        {!!  Form::close() !!}

      <div id='register_forgot_password' class='col-12'>
        <a href={{url('register')}} id='register_link'>Register</a>
        <a href={{url('forgot_password')}} id='forgot_password'>Forgot password</a>
        <p id='login_error'></p>
      </div>
    </div>
  </div>
</nav>
