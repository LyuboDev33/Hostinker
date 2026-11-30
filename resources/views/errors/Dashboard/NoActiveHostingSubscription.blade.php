<x-backend>

    <div class="no-hosting-container">

        <div class="no-hosting-card">

            <div class="no-hosting-icon">
                <i class="fa-solid fa-server"></i>
            </div>

            <h3>Нямате активен хостинг план</h3>

            <p>
                В момента нямате активен хостинг план.
                За да използвате тази функционалност, е необходимо
                да разполагате с активна хостинг услуга.
            </p>

            <p>
                Разгледайте нашите хостинг планове и изберете
                най-подходящия за вашия уебсайт.
            </p>

            <a href="{{ route('hosting.shared') }}"
               class="no-hosting-btn">

                Разгледайте хостинг плановете

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

</x-backend>
