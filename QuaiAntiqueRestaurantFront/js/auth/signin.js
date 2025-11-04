
const mailInput = document.getElementById("EmailInput");
const passwordInput = document.getElementById("PasswordInput");
const btnSignin = document.getElementById("btnSignin");

btnSignin.addEventListener("click", checkCredentials);


function checkCredentials() {
    // Ici il faudra appeler les credentials en BDD
    if (mailInput.value == 'test@mail.com'&& passwordInput.value == '123') {
    // Il faudra récupérer le vrai token en BDD
        const token='1234567890';
        setToken(token);

    // Placer ce token en cookie
    setCookie('role','admin', 7 );
        globalThis.location.replace("/dashboard")
    } 
    else {
        mailInput.classList.add('is-invalid');
        passwordInput.classList.add('is-invalid');
    }
}