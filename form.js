
const form = document.getElementById("registrationForm");

form.addEventListener("submit", function (event) {

    event.preventDefault();

    const formData = new FormData(form);

    fetch("save.php", {
        method: "POST",
        body: formData
    })

        .then(response => {
            if (!response.ok) {
                throw new Error("HTTP Error: " + response.status);
            }
            return response.text();
        })

        .then(data => {

            console.log("PHP Response:", data);

            if (data.trim() === "success") {

                alert("Registration Successfully Completed!");
                form.reset();

            } else {

                alert("Registration Failed: " + data);

            }

        })

        .catch(error => {

            console.error("Error:", error);
            alert("Something went wrong! Check Console.");

        });

});

async function deleteStudent(id) {

    if (!confirm("Are you sure you want to delete this student?")) {
        return;
    }

    try {
        const response = await fetch("api/delete.php", {
            method: "DELETE",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                id: id
            })
        });

        const data = await response.json();

        if (response.ok && data.success) {
            alert("Student deleted successfully");
            location.reload();
        } else {
            alert(data.message || "Delete failed");
        }

    } catch (error) {
        console.log(error);
        alert("Something went wrong");
    }
}