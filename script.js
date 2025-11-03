$(document).ready(function(){
  $('#regForm').on('submit', function(e){
    let valid = true;
    let name = $('#fullname').val().trim();
    let email = $('#email').val().trim();
    let phone = $('#phone').val().trim();

    if (name.length < 3 || !email.includes('@') || phone.length < 7) {
      valid = false;
      e.preventDefault();
      $('#formMessage').text('Please fill in all fields correctly.').css('color', 'red');
    }
  });
});
