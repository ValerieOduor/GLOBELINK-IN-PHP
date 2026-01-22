document.getElementById('signUp').addEventListener('click', () => {
  document.getElementById('container').classList.add('right-panel-active');
});
document.getElementById('signIn').addEventListener('click', () => {
  document.getElementById('container').classList.remove('right-panel-active');
});
document.addEventListener('DOMContentLoaded', function() {
  const loginLink = document.getElementById('login');
  
  loginLink.addEventListener('click', function(event) {
      // Uncomment the line below to prevent default behavior if you want to handle redirection manually
      event.preventDefault();

      // Redirect to the login/sign-up page
      window.location.href = 'login_sign.php';
  });
});
