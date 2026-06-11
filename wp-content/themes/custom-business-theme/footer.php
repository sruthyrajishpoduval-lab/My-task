<footer class="main-footer">

    <div class="container footer-flex">

        <p>
            © 2026 Matsio Digital Marketers Pvt. Ltd. All Rights Reserved.
        </p>

    </div>

</footer>

<?php wp_footer(); ?>

<script>
function toggleMenu() {

    var menu = document.getElementById("mainMenu");
    var icon = document.getElementById("menuIcon");

    menu.classList.toggle("active");

    if(menu.classList.contains("active")){
        icon.classList.remove("fa-bars");
        icon.classList.add("fa-times");
    } else {
        icon.classList.remove("fa-times");
        icon.classList.add("fa-bars");
    }
}
</script>

</body>
</html>