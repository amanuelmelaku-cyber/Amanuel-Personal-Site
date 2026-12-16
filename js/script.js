const projects = [
  { name: "Sample Project", status: "WIP" }
];

function renderBasicInfo() {
  const statusEl = document.getElementById("status-msg");
  if (statusEl) {
    statusEl.textContent = `Loaded ${projects.length} draft item(s)`;
  }
}

renderBasicInfo();