function validateForm() {
  var n = document.regForm.name.value.trim();
  var p = document.regForm.password.value.trim();
  var e = document.regForm.email.value.trim();
  var ph = document.regForm.phone.value.trim();

  
  if (!/^[A-Za-z]{6,}$/.test(n)) {
    alert("Name must contain at least 6 alphabets only.");
    return false;
  }

  
  if (p.length < 8) {
    alert("Password must be at least 8 characters long.");
    return false;
  }

  
  if (!/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(e)) {
    alert("Invalid email format.");
    return false;
  }

  if (!/^\d{10}$/.test(ph)) {
    alert("Phone number must be exactly 10 digits.");
    return false;
  }

  return true;
}