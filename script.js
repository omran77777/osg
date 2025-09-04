// Portfolio Filter
const filterBtns = document.querySelectorAll(".filter-btns .btn");
const cardItems = document.querySelectorAll(".card-item");

filterBtns.forEach(btn => {
    btn.addEventListener("click", () => {
        document.querySelector(".filter-btns .active").classList.remove("active");
        btn.classList.add("active");

        const filter = btn.getAttribute("data-filter");
        cardItems.forEach(item => {
            if(filter === "all" || item.classList.contains(filter)){
                item.style.display = "flex";
            }else{
                item.style.display = "none";
            }
        });
    });
});

// Scroll Animation for cards
const allCards = document.querySelectorAll('.card-item, .card2, .Services .card');
allCards.forEach(card => card.classList.add('show')); // تظهر مباشرة

// Header background on scroll
const header = document.getElementById('header');
window.addEventListener('scroll', () => {
    if(window.scrollY > 50){
        header.classList.add('scrolled');
    }else{
        header.classList.remove('scrolled');
    }
});
// Portfolio Filter
const filterBtns = document.querySelectorAll(".filter-btns .btn");
const cardItems = document.querySelectorAll(".card-item");

filterBtns.forEach(btn => {
    btn.addEventListener("click", () => {
        document.querySelector(".filter-btns .active").classList.remove("active");
        btn.classList.add("active");

        const filter = btn.getAttribute("data-filter");
        cardItems.forEach(item => {
            if(filter === "all" || item.classList.contains(filter)){
                item.style.display = "flex";
            }else{
                item.style.display = "none";
            }
        });
    });
});

// Staggered Scroll Animation
const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if(entry.isIntersecting){
            const children = entry.target.querySelectorAll('.card-item, .card2, .Services .card');
            children.forEach((child, index) => {
                setTimeout(() => {
                    child.classList.add('show');
                }, index * 150); // يظهر كل كرت بعد 150ms من السابق
            });
            observer.unobserve(entry.target);
        }
    });
}, {threshold: 0.1});

// راقب كل الأقسام التي تحتوي كروت
document.querySelectorAll('#Services, #Cards, #About, #Contact').forEach(section => {
    observer.observe(section);
});

// Header background on scroll
const header = document.getElementById('header');
window.addEventListener('scroll', () => {
    if(window.scrollY > 50){
        header.classList.add('scrolled');
    }else{
        header.classList.remove('scrolled');
    }
});
