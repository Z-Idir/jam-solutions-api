const fullPaswordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[\w@$!%*#?&]{8,}$/
function validatePassword(password) {
    const missing = [];

    if (password.length < 8) {
        missing.push("au moins 8 caractères");
    }

    if (!/[a-z]/.test(password)) {
        missing.push("une minuscule");
    }

    if (!/[A-Z]/.test(password)) {
        missing.push("une majuscule");
    }

    if (!/\d/.test(password)) {
        missing.push("un chiffre");
    }

    if (!/[@$!%*#?&]/.test(password)) {
        missing.push("un caractère spécial (@$!%*#?&)");
    }

    if (missing.length === 0) {
        return { valid: true };
    }

    return {
        valid: false,
        message: "Le mot de passe doit contenir " + missing.join(", ") + "."
    };
}
