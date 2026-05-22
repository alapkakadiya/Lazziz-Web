
        $(document).ready(function () {
  
  // Validate Username
  $('#usercheck').hide();
  let usernameError = true;
  $('#example-text-input').keyup(function () {
  validateUsername();
  });
  
  function validateUsername() {
  let usernameValue = $('#example-text-input').val();
  if (usernameValue.length == '') {
  $('#usercheck').show();
          $('#usercheck').html ("User Name is required.")
  usernameError = false;
  return false;
  }
  else if((usernameValue.length < 3)||
  (usernameValue.length > 33)) {
  $('#usercheck').show();
  $('#usercheck').html
  ("User ID is invalid.Between 3 to 33 character.Only letter and number are allowed.");
  usernameError = false;
  return false;
  }
  else {
  $('#usercheck').hide();
  }
  }

  

  // Validate Password
 $('#passcheck').hide();
  let passwordError = true;
  $('#exampleInputPassword1').keyup(function () {
  validatePassword();
  });
  function validatePassword() {
  let passwrdValue =
  $('#exampleInputPassword1').val();
  if (passwrdValue.length == '') {
  $('#passcheck').show();
 $('#passcheck').html("Password is Required ")
  passwordError = false;
  return false;
  }
  if ((passwrdValue.length < 8)||
  (passwrdValue.length > 15)) {
  $('#passcheck').show();
  $('#passcheck').html
  ("Password is invalid.Min 6 character & Max 8 character. Password must contain at least one small & one capital alphabet and numeric digit.");
  $('#passcheck').css("color", "red");
  passwordError = false;
  return false;
  } else {
  $('#passcheck').hide();
  }
  }
  
  //firstname validation
  $('#usernamecheck').hide();
  let userFirstnameError = true;
  $('#example-text-input-1').keyup(function () {
        validateFirstName();
  });
  
  function validateFirstName() {
  let usernameValue = $('#example-text-input-1').val();
  if (usernameValue.length == '') {
  $('#usernamecheck').show();
          $('#usernamecheck').html ("First Name is required.")
          userFirstnameError = false;
  return false;
  }
  else if((usernameValue.length < 3)||
  (usernameValue.length > 33)) {
  $('#usernamecheck').show();
  $('#usernamecheck').html
  ("First Name Invalid only alphabet[A-Z,a-z].");
  userFirstnameError = false;
  return false;
  }
  else {
  $('#usernamecheck').hide();
  }
  }

  //lastname validation
  $('#userlastcheck').hide();
  let userLastnameError = true;
  $('#example-text-input-2').keyup(function () {
        validateLastName();
  });

  function validateLastName() {
        let userlastnameValue = $('#example-text-input-2').val();
        if (userlastnameValue.length == '') {
        $('#userlastcheck').show();
                $('#userlastcheck').html ("Last Name is required.")
                userLastnameError = false;
        return false;
        }
        else if((userlastnameValue.length < 3)||
        (userlastnameValue.length > 33)) {
        $('#userlastcheck').show();
        $('#userlastcheck').html
        ("Last Name Invalid only alphabet[A-Z,a-z] and space allowed..");
        userLastnameError = false;
        return false;
        }
        else {
        $('#userlastcheck').hide();
        }
        }
  
  // Submit button
  $('#submitbtn').click(function () {
validateUsername();
validatePassword();
//validateEmail();
validateFirstName();
validateLastName();
if ((usernameError == true) &&
(passwordError == true) &&
(confirmPasswordError == true) &&
(userFirstnameError == true) &&(userLastnameError == true)) {
return true;
} else {
return false;
}
});
});
    