<!-- JavaScript for Show/Hide Password -->
<script>
function togglePassword() {
    var pwdField = document.getElementById("passwordField");
    var cpwdField = document.getElementById("cpasswordField");
    
    if (pwdField.type === "password") {
        pwdField.type = "text";
        if (cpwdField) cpwdField.type = "text"; // Check if confirm password exists
    } else {
        pwdField.type = "password";
        if (cpwdField) cpwdField.type = "password";
    }
}
</script>