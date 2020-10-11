<div id='register' class='row'>
  <h3 class='offset-md-3 col-6'>Register here</h3>
  <form id='register_form' class='col-6 offset-md-3'>
    <div class='row'>
      <div class='form-group form-inline'>
        <label for='reg_email'>Email: </label>
        <input id='reg_email' name='reg_email' type='text' class='form-controll col-6' />
        <label for='reg_password'>Password: </label>
        <input id='reg_password' name='reg_password' type='password' class='form-controll col-3'/>
        <button class='col-6' type='submit' id='register_btn'><i class="fas fa-user-plus"></i></button>
        <p class='error' id='register_error'></p>
        <meta name="csrf-token" content="{{ csrf_token() }}">
      </div>
    </div>
  </form>
</div>
