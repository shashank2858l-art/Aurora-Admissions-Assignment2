document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("auroraForm");
    if (!form) return;

    const usnInput = document.getElementById("usn");
    const reviewBtn = document.getElementById("reviewBtn");
    const editBtn = document.getElementById("editBtn");
    const reviewBox = document.getElementById("reviewBox");
    const reviewContent = document.getElementById("reviewContent");
    const initialActions = document.getElementById("initialActions");
    const formMsg = document.getElementById("formMsg");

    const fields = [...form.querySelectorAll("input, select, textarea")];

    usnInput.addEventListener("input", () => {
        usnInput.value = usnInput.value.toUpperCase();
    });

    fields.forEach(el => {
        if (el.type === "radio") return;
        el.addEventListener("blur", () => {
            el.classList.toggle("filled", el.value.trim().length > 0 && el.checkValidity());
        });
    });

    const escapeHtml = (text) => {
        const div = document.createElement("div");
        div.textContent = text;
        return div.innerHTML;
    };

    const getVal = (id) => document.getElementById(id).value.trim();

    const validateAll = () => {
        formMsg.textContent = "";
        if (getVal("name").length < 2) {
            formMsg.textContent = "Please enter the student's full name.";
            return false;
        }
        if (!/^[A-Z0-9]{6,12}$/.test(getVal("usn"))) {
            formMsg.textContent = "USN must contain 6–12 letters or digits.";
            return false;
        }
        if (!getVal("dob") || !getVal("blood")) {
            formMsg.textContent = "Please choose both Date of Birth and Blood Group.";
            return false;
        }
        if (!document.querySelector('input[name="gender"]:checked')) {
            formMsg.textContent = "Please select a gender option.";
            return false;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(getVal("email"))) {
            formMsg.textContent = "Please enter a valid email address.";
            return false;
        }
        if (!/^[0-9]{10}$/.test(getVal("mobile"))) {
            formMsg.textContent = "Mobile number must be exactly 10 digits.";
            return false;
        }
        if (getVal("address").length < 5) {
            formMsg.textContent = "Please provide a complete mailing address.";
            return false;
        }
        if (!getVal("course") || !getVal("semester") || !getVal("club")) {
            formMsg.textContent = "Please select Programme, Semester, and Preferred Club.";
            return false;
        }
        return true;
    };

    reviewBtn.addEventListener("click", () => {
        if (!validateAll()) return;
        const gender = document.querySelector('input[name="gender"]:checked').value;
        const rows = [
            ["Full Name", getVal("name")],
            ["USN", getVal("usn")],
            ["Date of Birth", getVal("dob")],
            ["Blood Group", getVal("blood")],
            ["Gender", gender],
            ["Email", getVal("email")],
            ["Mobile", getVal("mobile")],
            ["Programme", getVal("course")],
            ["Semester", getVal("semester")],
            ["Club", getVal("club")],
            ["Address", getVal("address")]
        ];
        reviewContent.innerHTML = rows
            .map(([k, v]) => `<div><span>${k}</span><strong>${escapeHtml(v)}</strong></div>`)
            .join("");
        reviewBox.hidden = false;
        initialActions.style.display = "none";
        reviewBox.scrollIntoView({ behavior: "smooth", block: "nearest" });
    });

    editBtn.addEventListener("click", () => {
        reviewBox.hidden = true;
        initialActions.style.display = "flex";
    });

    form.addEventListener("reset", () => {
        formMsg.textContent = "";
        reviewBox.hidden = true;
        initialActions.style.display = "flex";
        fields.forEach(el => el.classList.remove("filled"));
    });
});
