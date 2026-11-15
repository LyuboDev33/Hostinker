
@props([
    'sessionKey',
    'type' => 'danger',
    'title' => null,
    'text' => null,
    'modal' => false,
])

@if (session($sessionKey))

    @if ($modal)

        <div class="modal fade session-modal"
             id="{{ $sessionKey }}Modal"
             tabindex="-1"
             aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content session-modal__content">

                    <div class="modal-header session-modal__header">

                        <div class="session-modal__heading">

                            <div class="session-modal__icon">
                                <i class="fa-solid fa-circle-exclamation"></i>
                            </div>

                            @if ($title)
                                <h5 class="modal-title session-modal__title">
                                    {{ $title }}
                                </h5>
                            @endif

                        </div>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Затвори">
                        </button>

                    </div>

                    <div class="modal-body session-modal__body">

                        <div class="session-modal__alert alert-{{ $type }}">
                            {{ session($sessionKey) }}
                        </div>

                        @if ($text)
                            <p class="session-modal__text">
                                {{ $text }}
                            </p>
                        @endif

                        {{ $slot }}

                    </div>

                    <div class="modal-footer session-modal__footer">

                        <button type="button"
                                class="tg-btn tg-btn-two session-modal__button"
                                data-bs-dismiss="modal">
                            Затвори
                        </button>

                    </div>

                </div>

            </div>

        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalElement = document.getElementById('{{ $sessionKey }}Modal');

                if (modalElement && typeof bootstrap !== 'undefined') {
                    new bootstrap.Modal(modalElement).show();
                }
            });
        </script>

    @else

        <div class="alert alert-{{ $type }} mt-3">
            {{ session($sessionKey) }}
        </div>

    @endif

@endif
