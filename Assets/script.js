function validateForm() {
    let name = document.getElementById("name").value;
    let phone = document.getElementById("phone").value;
    let date = document.getElementById("date").value;

    if (name === "" || phone === "" || date === "") {
        alert("All fields are required!");
        return false;
    }

    alert("Appointment booked successfully!");
    return true;
}

function searchHospital() {
    let input = document.getElementById("hospitalInput").value;
    let result = document.getElementById("hospitalResult");

    if (input.toLowerCase() === "square hospital") {
        result.innerHTML = `
            <p>📍 Square Hospital, Dhaka</p>
            <a href="https://maps.google.com" target="_blank">View on Google Map</a>
        `;
    } else {
        result.innerHTML = "<p>No hospital found</p>";
    }
}

function verifyDoctor() {
    let input = document.getElementById("doctorInput").value;
    let result = document.getElementById("doctorResult");

    if (input === "DR123") {
        result.innerHTML = "✅ Doctor is BMDC Registered";
    } else {
        result.innerHTML = "❌ Doctor not found";
    }
}
