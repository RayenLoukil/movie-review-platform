function genererCaptcha() {
    let ch = "";
    for (let i = 0; i < 5; i++) {
        let r = String.fromCharCode(Math.floor(Math.random() * 75) + 48);
        ch += r;
    }
    document.getElementById("sp").innerHTML = ch;
    document.getElementById("cap").value = "";
    document.getElementById("sp").style.color = "black";
}

function verif() {
    let valid = true;

    // Reset colors
    document.getElementById("sl").style.color = "black";
    document.getElementById("mdp").style.color = "black";
    document.getElementById("sp").style.color = "black";

    let filmIndex = document.getElementById("sl").selectedIndex;
    let mdp = document.getElementById("mdp").value.trim();
    let cap = document.getElementById("cap").value.trim();
    let captchaText = document.getElementById("sp").innerHTML;

    if (filmIndex === 0) {
        document.getElementById("sl").style.color = "red";
        valid = false;
    }

    if (!(mdp.length >= 6 && mdp.length <= 10 && /[A-Z]/.test(mdp) && /[0-9]/.test(mdp))) {
        document.getElementById("mdp").style.color = "red";
        valid = false;
    }

    let capNum = parseInt(cap);
    if (isNaN(capNum) || capNum !== countUpper(captchaText)) {
        document.getElementById("sp").style.color = "red";
        valid = false;
    }

    
}


function countUpper(str) {
    let count = 0;
    for (let i = 0; i < str.length; i++) {
        if (str[i] >= "A" && str[i] <= "Z") count++;
    }
    return count;
}
