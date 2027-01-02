// Find the contact form and the dark-mode button using their IDs
var form = document.getElementById("contact-form");
var toggleButton = document.getElementById("theme-toggle");

// Helper function to update the button label based on whether dark mode is active
function updateToggleLabel() {
  if (!toggleButton) {
    return;
  }

  if (document.body.classList.contains("dark-mode")) {
    toggleButton.textContent = "Light Mode";
  } else {
    toggleButton.textContent = "Dark Mode";
  }
}

// localStorage remembers the user's choice across page reloads (wrapped in try/catch in case browser blocks storage)
try {
  if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark-mode");
  }
} catch (e) {
  // Ignore storage errors and fall back to default light mode
}

updateToggleLabel();

// Toggle dark mode when the button is clicked
if (toggleButton) {
  toggleButton.onclick = function () {
    // classList.toggle() adds "dark-mode" if missing, or removes it if already present
    var isDark = document.body.classList.toggle("dark-mode");

    try {
      localStorage.setItem("theme", isDark ? "dark" : "light");
    } catch (e) {
      // Ignore storage errors
    }

    updateToggleLabel();
  };
}

// Run this function whenever the user clicks "Send Message"
if (form) {
  form.onsubmit = function () {
    // .trim() removes extra spaces at the start and end so users can't submit only spaces
    var name = document.getElementById("full_name").value.trim();
    var email = document.getElementById("email").value.trim();
    var comment = document.getElementById("comment").value.trim();
    var message = document.getElementById("message");

    if (name === "" || email === "" || comment === "") {
      message.textContent = "Please fill in Name, Email, and Comment.";
      message.style.color = "red";
      return false; // Stops the form from sending to PHP
    }

    // All required fields have text, so allow the form to submit normally
    return true;
  };
}