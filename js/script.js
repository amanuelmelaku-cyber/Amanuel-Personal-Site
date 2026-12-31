var form = document.getElementById("contact-form");

form.onsubmit = function () {
  var name = document.getElementById("full_name").value;
  var email = document.getElementById("email").value;
  var comment = document.getElementById("comment").value;
  var message = document.getElementById("message");

  if (name === "" || email === "" || comment === "") {
    message.textContent = "Please fill in Name, Email, and Comment.";
    message.style.color = "red";
    return false;
  }

  return true;
};