<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <title>Главная страница</title>
</head>

<body>
    <div class="wrapper">
        <div class="header">
            <div class="header__menu">
                <a href="" class="logo">Illuminos</a>
                <div class="page-index">
                    <div class="menu">
                        <div class="burger-menu" id="burgerMenu">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="menu-links" id="menuLinks">
                            <a class="link" href="index.php">главная</a>
                            <a class="link" href="movies.php">фильмы</a>
                            <a class="link" href="serials.php">сериалы</a>
                            <a class="link" href="profile.php">профиль</a>
                        </div>
                    </div>
                </div>
                <button class="button">
                    <a href="" class="btn__text">поиск</a>
                </button>
            </div>
        </div>
        <div class="content1">
            <div class="txt">НОВИНКИ</div>
            <div class="slider__wrapper">
                <div class="nav-btn prev-btn">
                    <i class="fas fa-chevron-left"></i>
                </div>
                <div class="slider-container">
                    <div class="slider">
                        <div class="slide">
                            <div class="slide-img"></div>
                        </div>
                        <div class="slide">
                            <div class="slide-img"></div>
                        </div>
                        <div class="slide">
                            <div class="slide-img"></div>
                        </div>
                        <div class="slide">
                            <div class="slide-img"></div>
                        </div>
                        <div class="slide">
                            <div class="slide-img"></div>
                        </div>
                        <div class="slide">
                            <div class="slide-img"></div>
                        </div>
                    </div>
                </div>
                <div class="nav-btn next-btn">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>
        </div>
        <div class="content1 content2">
            <div class="txt">УЖАСЫ</div>
            <div class="movies-toggle">
                <button class="toggle-btn" data-target="moviesGrid1">
                    <span>Показать фильмы</span>
                    <span class="arrow">▼</span>
                </button>
            </div>
            <div class="list__film" id="moviesGrid1">
                <div class="film img1"></div>
                <div class="film img2"></div>
                <div class="film img3"></div>
                <div class="film img4"></div>
            </div>
        </div>
        <div class="content1">
            <div class="txt">ДРАМЫ</div>
            <div class="movies-toggle">
                <button class="toggle-btn" data-target="moviesGrid2">
                    <span>Показать фильмы</span>
                    <span class="arrow">▼</span>
                </button>
            </div>
            <div class="list__film" id="moviesGrid2">
                <div class="film img5"></div>
                <div class="film img6"></div>
                <div class="film img7"></div>
                <div class="film img8"></div>
            </div>
        </div>
        <div class="content1 content2">
            <div class="txt">КОМЕДИИ</div>
            <div class="movies-toggle">
                <button class="toggle-btn" data-target="moviesGrid3">
                    <span>Показать фильмы</span>
                    <span class="arrow">▼</span>
                </button>
            </div>
            <div class="list__film" id="moviesGrid3">
                <div class="film img9"></div>
                <div class="film img10"></div>
                <div class="film img11"></div>
                <div class="film img12"></div>
            </div>
        </div>
        <div class="line _m75"></div>
        <footer class="footer">
            <div class="text">Если остались вопросы:</div>
            <div class="info">
                <div>illuminos@mail.com</div>
                <div>8-800-554-1020</div>
                <button class="btn__footer">Напишите нам</button>
            </div>
        </footer>
    </div>
    <script>
        //слайдер
        document.addEventListener("DOMContentLoaded", function () {
            const slider = document.querySelector(".slider");
            const slides = document.querySelectorAll(".slide");
            const dots = document.querySelectorAll(".dot");
            const prevBtn = document.querySelector(".prev-btn");
            const nextBtn = document.querySelector(".next-btn");

            let currentGroup = 0;
            let slidesPerView = getSlidesPerView();
            const totalSlides = slides.length;
            let totalGroups = Math.ceil(totalSlides / slidesPerView);

            function getSlidesPerView() {
                if (window.innerWidth <= 768) return 1;
                return 3;
            }

            function updateSlider() {
                slidesPerView = getSlidesPerView();
                totalGroups = Math.ceil(totalSlides / slidesPerView);

                updateDots();

                if (currentGroup >= totalGroups) {
                    currentGroup = totalGroups - 1;
                }
                goToSlideGroup(currentGroup);
            }

            function updateDots() {
                const dotsContainer = document.querySelector(".slider-dots");
                dotsContainer.innerHTML = "";

                for (let i = 0; i < totalGroups; i++) {
                    const dot = document.createElement("div");
                    dot.className = `dot ${i === currentGroup ? "active" : ""}`;
                    dot.addEventListener("click", () => {
                        clearInterval(slideInterval);
                        goToSlideGroup(i);
                        slideInterval = setInterval(nextSlideGroup, 4000);
                    });
                    dotsContainer.appendChild(dot);
                }
            }
            function goToSlideGroup(groupIndex) {
                if (groupIndex < 0) {
                    currentGroup = totalGroups - 1;
                } else if (groupIndex >= totalGroups) {
                    currentGroup = 0;
                } else {
                    currentGroup = groupIndex;
                }
                const translateX = -currentGroup * 30;
                slider.style.transform = `translateX(${translateX}%)`;
            }

            function nextSlideGroup() {
                goToSlideGroup(currentGroup + 1);
            }

            let slideInterval = setInterval(nextSlideGroup, 4000);

            nextBtn.addEventListener("click", function () {
                clearInterval(slideInterval);
                nextSlideGroup();
                slideInterval = setInterval(nextSlideGroup, 4000);
            });

            prevBtn.addEventListener("click", function () {
                clearInterval(slideInterval);
                prevSlideGroup();
                slideInterval = setInterval(nextSlideGroup, 4000);
            });

            window.addEventListener("resize", function () {
                clearInterval(slideInterval);
                updateSlider();
                slideInterval = setInterval(nextSlideGroup, 4000);
            });

            updateSlider();
        });



        //раскрывающиеся окна фильмов
        document.addEventListener('DOMContentLoaded', function () {
            function toggleMovies(button) {
                const targetId = button.getAttribute('data-target');
                const moviesGrid = document.getElementById(targetId);
                const arrow = button.querySelector('.arrow');
                const textSpan = button.querySelector('span:first-child');
                moviesGrid.classList.toggle('show');

                arrow.classList.toggle('rotated');

                if (moviesGrid.classList.contains('show')) {
                    textSpan.textContent = 'Скрыть фильмы';
                } else {
                    textSpan.textContent = 'Показать фильмы';
                }
            }

            function initMobileView() {
                const isMobile = window.innerWidth <= 768;
                const buttons = document.querySelectorAll('.toggle-btn');

                buttons.forEach(button => {
                    const targetId = button.getAttribute('data-target');
                    const moviesGrid = document.getElementById(targetId);
                    const arrow = button.querySelector('.arrow');
                    const textSpan = button.querySelector('span:first-child');

                    if (isMobile) {
                        moviesGrid.classList.remove('show');
                        arrow.classList.remove('rotated');
                        textSpan.textContent = 'Показать фильмы';
                    } else {
                        moviesGrid.classList.add('show');
                        textSpan.textContent = 'Скрыть фильмы';
                        arrow.classList.add('rotated');
                    }

                    button.addEventListener('click', function () {
                        toggleMovies(this);
                    });
                });
            }

            initMobileView();
            window.addEventListener('resize', initMobileView);
        });
    </script>
    <script src="assets/js/script.js"></script>
</body>

</html>