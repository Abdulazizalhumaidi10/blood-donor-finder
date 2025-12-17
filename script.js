// Register form validation
const donorForm = document.getElementById("donorForm");
if (donorForm) {
  donorForm.addEventListener("submit", (e) => {
    const name = document.getElementById("full_name").value.trim();
    const age = Number(document.getElementById("age").value);
    const blood = document.getElementById("blood_type").value;
    const city = document.getElementById("city").value.trim();
    const phone = document.getElementById("phone").value.trim();

    const phoneOk = /^[0-9+\-\s]{7,20}$/.test(phone);

    if (!name || !age || !blood || !city || !phone) {
      alert("Please fill all fields.");
      e.preventDefault();
      return;
    }
    if (age < 18 || age > 65) {
      alert("Age must be between 18 and 65.");
      e.preventDefault();
      return;
    }
    if (!phoneOk) {
      alert("Please enter a valid phone number.");
      e.preventDefault();
      return;
    }
  });
}

// Find form validation
const findForm = document.getElementById("findForm");
if (findForm) {
  findForm.addEventListener("submit", (e) => {
    const blood = document.getElementById("find_blood").value;
    if (!blood) {
      alert("Please select blood type.");
      e.preventDefault();
    }
  });
}

// Filter results table
const tableFilter = document.getElementById("tableFilter");
const resultTable = document.getElementById("resultTable");
if (tableFilter && resultTable) {
  tableFilter.addEventListener("input", () => {
    const q = tableFilter.value.toLowerCase();
    const rows = Array.from(resultTable.querySelectorAll("tr")).slice(1);
    rows.forEach((row) => {
      row.style.display = row.innerText.toLowerCase().includes(q) ? "" : "none";
    });
  });
}
