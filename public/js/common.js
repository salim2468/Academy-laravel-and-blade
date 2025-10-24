
function validateEmail(email, oldEmail = null) {

    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    
    if(!email || email.length === 0) {
        return 'Required Email';
    }
    if(!emailPattern.test(email)) {
        return 'Invalid Email';
    }
    if(oldEmail && oldEmail === email ) {
        return 'Email matched with previous one';
    }
}
