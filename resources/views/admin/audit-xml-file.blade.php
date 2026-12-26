<x-backend>

    @section('SEO')
        <title>Одиторски файл | HostFox</title>
        <meta name="robots" content="noindex, nofollow">
    @endsection

    <section class="audit-file-section py-4">

        <div class="container">

            <div class="mb-4">

                <h2>Одиторски файл</h2>

                <p class="text-muted">
                    Генериране на стандартизиран одиторски файл по Наредба Н-18.
                </p>

            </div>

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <div class="bg-light rounded p-3">

                            <i class="fa-solid fa-file-code fa-2x text-primary"></i>

                        </div>

                        <div>

                            <h4 class="mb-1">
                                Месечен одиторски файл
                            </h4>

                            <p class="text-muted mb-0">
                                XML формат · Windows-1251
                            </p>

                        </div>

                    </div>

                    <div class="alert alert-info">

                        <i class="fa-solid fa-circle-info me-2"></i>

                        Файлът се генерира за предходния календарен месец.
                        Проверете съдържанието му преди подаване към НАП.

                    </div>

                    <a href="{{ route('super_admin.xml.download') }}"
                        class="btn btn-primary">

                        <i class="fa-solid fa-download me-2"></i>

                        Изтегли XML файл

                    </a>

                </div>

            </div>

        </div>

    </section>

</x-backend>
