<script>
// Navigation functionality
const servicesNavItem = document.getElementById("servicesNavItem");
const blogsNavItem = document.getElementById("blogsNavItem");
const homeNavItem = document.getElementById("homeNavItem");
const mobileServicesNavItem = document.getElementById("mobileServicesNavItem");
const mobileBlogsNavItem = document.getElementById("mobileBlogsNavItem");
const mobileHomeNavItem = document.getElementById("mobileHomeNavItem");
const servicesSection = document.getElementById("servicesSection");
const blogsSection = document.getElementById("blogsSection");
const aboutSection = document.getElementById("aboutSection");
const backButton = document.getElementById("backButton");
const blogBackButton = document.getElementById("blogBackButton");
const aboutBackButton = document.getElementById("aboutBackButton");
const mainContent = document.querySelector("main");

// Show services section function
const showServices = () => {
    // Check if we're on homepage, if so show section, otherwise navigate
    if (window.location.pathname === '/') {
        closeSidebar();
        const allSections = mainContent.querySelectorAll("section:not(#servicesSection)");
        allSections.forEach((section) => {
            section.style.display = "none";
        });
        servicesSection.classList.remove("hidden");
    } else {
        window.location.href = '{{ route("frontend.services.index") }}';
    }
};

// Show blogs section function
const showBlogs = () => {
    // Check if we're on homepage, if so show section, otherwise navigate
    if (window.location.pathname === '/') {
        closeSidebar();
        const allSections = mainContent.querySelectorAll("section:not(#blogsSection)");
        allSections.forEach((section) => {
            section.style.display = "none";
        });
        blogsSection.classList.remove("hidden");
    } else {
        window.location.href = '{{ route("frontend.blogs.index") }}';
    }
};

// Show about section function
const showAbout = () => {
    closeSidebar();
    const allSections = mainContent.querySelectorAll("section:not(#aboutSection)");
    allSections.forEach((section) => {
        section.style.display = "none";
    });
    aboutSection.classList.remove("hidden");
};

// Show contact section function
const showContact = () => {
    closeSidebar();
    const allSections = mainContent.querySelectorAll("section:not(#contactSection)");
    allSections.forEach((section) => {
        section.style.display = "none";
    });
    const contactSection = document.getElementById("contactSection");
    contactSection.classList.remove("hidden");
};

// Show case studies function
const showCaseStudies = () => {
    // Check if we're on homepage, if so navigate to case studies page
    if (window.location.pathname === '/') {
        window.location.href = '{{ route("case_studies.index") }}';
    } else {
        window.location.href = '{{ route("case_studies.index") }}';
    }
};

// Back to home functionality
const goHome = () => {
    const contactSection = document.getElementById("contactSection");
    [servicesSection, blogsSection, contactSection, aboutSection].forEach(section => {
        section.classList.add("hidden");
    });
    const allSections = mainContent.querySelectorAll("section:not(#servicesSection):not(#blogsSection):not(#contactSection):not(#aboutSection)");
    allSections.forEach((section) => {
        section.style.display = "";
    });
};

// Event listeners
if (servicesNavItem) servicesNavItem.addEventListener("click", showServices);
if (mobileServicesNavItem) mobileServicesNavItem.addEventListener("click", showServices);
if (blogsNavItem) blogsNavItem.addEventListener("click", showBlogs);
if (mobileBlogsNavItem) mobileBlogsNavItem.addEventListener("click", showBlogs);

// Case studies navigation
const portfolioNavItem = document.getElementById("portfolioNavItem");
const mobilePortfolioNavItem = document.getElementById("mobilePortfolioNavItem");
if (portfolioNavItem) portfolioNavItem.addEventListener("click", showCaseStudies);
if (mobilePortfolioNavItem) mobilePortfolioNavItem.addEventListener("click", showCaseStudies);

// Contact navigation
const mobileContactNavItem = document.getElementById("mobileContactNavItem");
if (mobileContactNavItem) mobileContactNavItem.addEventListener("click", showContact);

// See Works button
const seeWorksBtn = document.getElementById("seeWorksBtn");
if (seeWorksBtn) seeWorksBtn.addEventListener("click", showCaseStudies);

const aboutNavItem = document.getElementById("aboutNavItem");
const mobileAboutNavItem = document.getElementById("mobileAboutNavItem");
if (aboutNavItem) aboutNavItem.addEventListener("click", showAbout);
if (mobileAboutNavItem) mobileAboutNavItem.addEventListener("click", showAbout);

// About me buttons
const allButtons = document.querySelectorAll("button");
allButtons.forEach((btn) => {
    if (btn.textContent.trim() === "About me") {
        btn.addEventListener("click", showAbout);
    }
});

// Contact buttons
const ctaBtn = document.getElementById("ctaBtn");
const ctaContactBtn = document.getElementById("ctaContactBtn");
const footerContactBtn = document.getElementById("footerContactBtn");
const contactBackButton = document.getElementById("contactBackButton");

if (ctaBtn) ctaBtn.addEventListener("click", showContact);
if (ctaContactBtn) ctaContactBtn.addEventListener("click", showContact);
if (footerContactBtn) footerContactBtn.addEventListener("click", showContact);

// Back buttons
if (backButton) backButton.addEventListener("click", goHome);
if (blogBackButton) blogBackButton.addEventListener("click", goHome);
if (contactBackButton) contactBackButton.addEventListener("click", goHome);
if (aboutBackButton) aboutBackButton.addEventListener("click", goHome);
if (homeNavItem) homeNavItem.addEventListener("click", goHome);
if (mobileHomeNavItem) mobileHomeNavItem.addEventListener("click", () => {
    closeSidebar();
    goHome();
});
</script>