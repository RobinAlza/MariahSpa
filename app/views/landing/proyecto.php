<!-- navbar -->
<?php include("components/navbarLanding.php") ?>
<section class="h-100">
    <div>
        Informacion Proyecto
    </div>
</section>
<!-- Footer -->
<?php include("components/footer.php") ?>
<script>
    const btnPasswordInput = document.getElementById('seeButton');
    btnPasswordInput.addEventListener("click", () => {
        const passwordInput = document.getElementById('passwordInput');
        const icon = document.getElementById('icon');
        passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';

        icon.textContent = passwordInput.type === 'password' ? 'visibility' : 'visibility_off';
    });
</script>