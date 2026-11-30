
document.addEventListener("DOMContentLoaded", function () {

    // SEARCH FUNCTION
    const gigSearch = document.getElementById("gigSearch");
    const categoryFilter = document.getElementById("categoryFilter");
    const gigItems = document.querySelectorAll(".gig-item");

    function filterGigs() {

        let searchValue = gigSearch.value.toLowerCase();
        let categoryValue = categoryFilter.value;
        let visibleCount = 0;

        gigItems.forEach(function (gig) {

            let text = gig.innerText.toLowerCase();
            let category = gig.dataset.category;

            let matchesSearch = text.includes(searchValue);

            let matchesCategory =
                categoryValue === "all" ||
                category === categoryValue;

            if (matchesSearch && matchesCategory) {
                gig.style.display = "";
                visibleCount++;
            } else {
                gig.style.display = "none";
            }

        });

        const noResults = document.getElementById("noResults");

        if (noResults) {
            noResults.style.display =
                visibleCount === 0 ? "block" : "none";
        }
    }

    gigSearch.addEventListener("input", filterGigs);
    categoryFilter.addEventListener("change", filterGigs);


    // HERO SEARCH
    document.getElementById("searchForm").addEventListener("submit", function (e) {

        e.preventDefault();

        let value = document.getElementById("searchInput").value;

        gigSearch.value = value;

        filterGigs();

        document.getElementById("explore").scrollIntoView({
            behavior: "smooth"
        });

    });


    // QUICK SEARCH
    document.querySelectorAll(".quick-search").forEach(function (link) {

        link.addEventListener("click", function (e) {

            e.preventDefault();

            gigSearch.value = this.innerText;

            filterGigs();

            document.getElementById("explore").scrollIntoView({
                behavior: "smooth"
            });

        });

    });


    // CATEGORY CARD FILTER
    document.querySelectorAll(".category-card").forEach(function (card) {

        card.addEventListener("click", function () {

            document.querySelectorAll(".category-card").forEach(function (item) {
                item.classList.remove("selected");
            });

            this.classList.add("selected");

            categoryFilter.value = this.dataset.category;

            gigSearch.value = "";

            filterGigs();

            document.getElementById("explore").scrollIntoView({
                behavior: "smooth"
            });

        });

    });


    // GIG DETAILS MODAL
    const gigModal = new bootstrap.Modal(
        document.getElementById("gigModal")
    );

    document.querySelectorAll(".view-gig").forEach(function (button) {

        button.addEventListener("click", function () {

            document.getElementById("detailTitle").innerText =
                this.dataset.title;

            document.getElementById("detailSeller").innerText =
                this.dataset.seller;

            document.getElementById("detailPrice").innerText =
                "Rs. " + Number(this.dataset.price).toLocaleString("en-PK");

            document.getElementById("detailCategory").innerText =
                this.dataset.category;

            document.getElementById("detailDescription").innerText =
                this.dataset.description;

            gigModal.show();

        });

    });


    // LOGIN AND REGISTER TABS
    const loginTab = document.getElementById("loginTab");
    const registerTab = document.getElementById("registerTab");

    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");

    loginTab.addEventListener("click", function () {

        loginTab.classList.add("active");
        registerTab.classList.remove("active");

        loginForm.classList.remove("d-none");
        registerForm.classList.add("d-none");

    });

    registerTab.addEventListener("click", function () {

        registerTab.classList.add("active");
        loginTab.classList.remove("active");

        registerForm.classList.remove("d-none");
        loginForm.classList.add("d-none");

    });


    // FRONTEND DEMO FORMS
    loginForm.addEventListener("submit", function (e) {
        e.preventDefault();
        alert("Login will be connected with PHP in the next step.");
    });

    registerForm.addEventListener("submit", function (e) {
        e.preventDefault();
        alert("Registration will be connected with PHP in the next step.");
    });


    // DEMO ORDER BUTTON
    document.getElementById("placeOrder").addEventListener("click", function () {
        alert("Order placement will be connected with PHP and MySQL in the next step.");
    });


    // SHOW ALL SERVICES
    document.getElementById("showAll").addEventListener("click", function () {

        gigSearch.value = "";
        categoryFilter.value = "all";

        document.querySelectorAll(".category-card").forEach(function (item) {
            item.classList.remove("selected");
        });

        filterGigs();

    });


    // ADD NAVBAR SHADOW ON SCROLL
    window.addEventListener("scroll", function () {

        const navbar = document.querySelector(".custom-nav");

        if (window.scrollY > 40) {
            navbar.style.boxShadow = "0 5px 20px rgba(20,43,73,0.10)";
        } else {
            navbar.style.boxShadow = "0 2px 20px rgba(20,43,73,0.05)";
        }

    });

});
