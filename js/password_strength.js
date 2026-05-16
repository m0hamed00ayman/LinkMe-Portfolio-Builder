document.getElementById("password").addEventListener("input", checkPassword);
function checkPassword() {
    let password = document.getElementById("password").value;
    if(password.length === 0) {
        document.getElementById("strengthBar").style.display = "none";
        return;
    }
    fetch("../php/check_password.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "password1="+encodeURIComponent(password)
    })
    .then(response => response.json())
    .then(data => {
        let score = data.score;
        document.getElementById("strengthBar").style.display = "block";
        for (let i = 1; i < 5; i++) {
            document.getElementById("s" + i).style.background =  "#ddd";
        }
        let label = document.getElementById("strengthLabel");
        if (score < 3) {
            label.textContent = "Weak";
            label.style.color = "red";
        } else if (score < 4) {
            label.textContent = "Medium";
            label.style.color = "orange";
        } else {
            label.textContent = "Strong";
            label.style.color = "green";
        }
        for(let i=1; i<=score && i<=4; i++){
            document.getElementById("s"+i).style.background = 
                score<=2 ? "red" : 
                score==3 ? "orange" : "green";
        }


    })
}