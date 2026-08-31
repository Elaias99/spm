document.addEventListener('DOMContentLoaded', () => {

    const app = document.getElementById('questionnaire-app');

    if (!app) {
        return;
    }

    const reviewUrl = app.dataset.reviewUrl;
    const saveUrl = app.dataset.saveUrl;
    const csrfToken = app.dataset.csrfToken;

    const totalQuestions =
        Number(app.dataset.totalQuestions);


    const sections =
        [...document.querySelectorAll('.question-section')];

    const sectionTabs =
        [...document.querySelectorAll('.section-nav-item')];

    const questionCards =
        [...document.querySelectorAll('.question-card')];

    const nextButtons =
        document.querySelectorAll('.next-section');

    const previousButtons =
        document.querySelectorAll('.previous-section');


    const progressFill =
        document.getElementById('progress-fill');

    const progressPercentage =
        document.getElementById('progress-percentage');

    const answeredCounter =
        document.getElementById('answered-counter');

    const globalSaveState =
        document.getElementById('global-save-state');

    const message =
        document.getElementById('questionnaire-message');


    let currentSection = 0;



    /* =========================================================
       UTILIDADES
    ========================================================== */

    function setSaveState(state, text) {

        globalSaveState.className =
            `global-save-state ${state}`;

        globalSaveState.textContent = text;

    }


    function showMessage(text, type = 'warning') {

        message.hidden = false;

        message.className =
            `questionnaire-message ${type}`;

        message.textContent = text;


        window.clearTimeout(
            message.dataset.timeout
        );


        const timeout = window.setTimeout(() => {
            message.hidden = true;
        }, 4500);


        message.dataset.timeout = timeout;

    }



    /* =========================================================
       NAVEGACIÓN ENTRE SECCIONES
    ========================================================== */

    function showSection(index) {

        if (index < 0 || index >= sections.length) {
            return;
        }


        currentSection = index;


        sections.forEach((section, sectionIndex) => {

            section.classList.toggle(
                'active',
                sectionIndex === index
            );

        });


        sectionTabs.forEach((tab, tabIndex) => {

            tab.classList.toggle(
                'active',
                tabIndex === index
            );

        });


        window.scrollTo({
            top: 0,
            behavior: 'smooth',
        });

    }



    sectionTabs.forEach(tab => {

        tab.addEventListener('click', () => {

            showSection(
                Number(tab.dataset.sectionTarget)
            );

        });

    });



    nextButtons.forEach(button => {

        button.addEventListener('click', () => {

            showSection(
                Number(button.dataset.sectionIndex) + 1
            );

        });

    });



    previousButtons.forEach(button => {

        button.addEventListener('click', () => {

            showSection(
                Number(button.dataset.sectionIndex) - 1
            );

        });

    });



    /* =========================================================
       PROGRESO
    ========================================================== */

    function updateProgress() {

        const answeredCards =
            questionCards.filter(card =>
                card.querySelector(
                    'input[type="radio"]:checked'
                )
            );


        const answered = answeredCards.length;


        const percentage =
            totalQuestions > 0
                ? Math.round(
                    (answered / totalQuestions) * 100
                )
                : 0;


        answeredCounter.textContent =
            `${answered} / ${totalQuestions}`;


        progressPercentage.textContent =
            `${percentage}%`;


        progressFill.style.width =
            `${percentage}%`;



        sections.forEach((section, index) => {

            const cards =
                [...section.querySelectorAll('.question-card')];


            const completed =
                cards.filter(card =>
                    card.querySelector(
                        'input[type="radio"]:checked'
                    )
                ).length;


            const total = cards.length;


            const sidebarCounter =
                document.querySelector(
                    `[data-section-counter="${index}"]`
                );


            const headerCounter =
                document.querySelector(
                    `[data-section-header-counter="${index}"]`
                );


            if (sidebarCounter) {
                sidebarCounter.textContent = completed;
            }


            if (headerCounter) {
                headerCounter.textContent =
                    `${completed} / ${total}`;
            }


            const tab =
                document.querySelector(
                    `[data-section-target="${index}"]`
                );


            if (tab) {

                tab.classList.toggle(
                    'completed',
                    completed === total && total > 0
                );

            }

        });

    }



    /* =========================================================
       GUARDAR RESPUESTA
    ========================================================== */

    async function saveAnswer(input) {

        const card =
            input.closest('.question-card');


        const questionId =
            card.dataset.questionId;


        const previousValue =
            card.dataset.savedValue || '';


        const radios =
            [...card.querySelectorAll(
                'input[type="radio"]'
            )];


        const status =
            card.querySelector(
                '.question-save-status'
            );


        radios.forEach(radio => {
            radio.disabled = true;
        });


        status.innerHTML =
            '<span class="saving">Guardando...</span>';


        setSaveState(
            'saving',
            'Guardando cambios...'
        );


        try {

            const response = await fetch(saveUrl, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },

                body: JSON.stringify({
                    question_id: questionId,
                    response: input.value,
                }),

            });


            if (!response.ok) {
                throw new Error(
                    'No fue posible guardar la respuesta.'
                );
            }


            card.dataset.savedValue =
                input.value;


            status.innerHTML =
                '<span class="saved">✓ Guardado</span>';


            setSaveState(
                'saved',
                '✓ Todos los cambios guardados'
            );


            updateProgress();

        }
        catch (error) {


            radios.forEach(radio => {

                radio.checked =
                    radio.value === previousValue;

            });


            status.innerHTML =
                '<span class="error">No se pudo guardar</span>';


            setSaveState(
                'error',
                '⚠ Error al guardar'
            );


            showMessage(
                'No se pudo guardar la respuesta. Intenta nuevamente.',
                'error'
            );


            updateProgress();

        }
        finally {

            radios.forEach(radio => {
                radio.disabled = false;
            });

        }

    }



    questionCards.forEach(card => {

        const radios =
            card.querySelectorAll(
                'input[type="radio"]'
            );


        radios.forEach(radio => {

            radio.addEventListener(
                'change',
                () => saveAnswer(radio)
            );

        });

    });



    /* =========================================================
       REVISIÓN
    ========================================================== */

    const reviewButton =
        document.getElementById(
            'review-questionnaire'
        );


    if (reviewButton) {

        reviewButton.addEventListener(
            'click',
            () => {


                const unansweredCards =
                    questionCards.filter(card =>
                        !card.querySelector(
                            'input[type="radio"]:checked'
                        )
                    );


                if (unansweredCards.length > 0) {


                    const firstUnanswered =
                        unansweredCards[0];


                    const section =
                        firstUnanswered.closest(
                            '.question-section'
                        );


                    const index =
                        Number(section.dataset.section);


                    showSection(index);


                    showMessage(
                        `Faltan ${unansweredCards.length} preguntas por responder.`,
                        'warning'
                    );


                    firstUnanswered.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center',
                    });


                    return;
                }


                window.location.href = reviewUrl;


                /*
                 * El siguiente paso será:
                 *
                 * window.location.href =
                 *     '/evaluations/.../review';
                 */

            }
        );

    }



    updateProgress();

});