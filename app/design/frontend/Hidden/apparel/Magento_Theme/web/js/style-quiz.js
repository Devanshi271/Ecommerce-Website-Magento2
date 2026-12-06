define([
    'jquery',
    'Magento_Ui/js/modal/modal',
    'mage/url',
    'domReady!'
], function ($, modal, urlBuilder) {
    'use strict';

    return function (config) {
        var options = {
            type: 'popup',
            responsive: true,
            innerScroll: true,
            title: 'Your Style Journey',
            buttons: [],
            modalClass: 'style-quiz-modal-container'
        };

        var quizModal = modal(options, $('#style-quiz-modal'));
        var currentStep = 0;
        var answers = {};
 
        var questions = [
            {
                id: 'style',
                question: 'What is your primary style?',
                options: [
                    { label: 'Casual', value: 'casual', icon: '👕' },
                    { label: 'Formal', value: 'formal', icon: '👔' },
                    { label: 'Sporty', value: 'sporty', icon: '🏃' },
                    { label: 'Streetwear', value: 'street', icon: '👟' }
                ]
            },
            {
                id: 'color',
                question: 'Which color palette do you prefer?',
                options: [
                    { label: 'Minimalist (Black/White)', value: 'bw', icon: '⚫⚪' },
                    { label: 'Vibrant Colors', value: 'vibrant', icon: '🌈' },
                    { label: 'Earthy Tones', value: 'earth', icon: '⛰️' },
                    { label: 'Pastels', value: 'pastel', icon: '🌸' }
                ]
            },
            {
                id: 'gender',
                question: 'Who are you shopping for?',
                options: [
                    { label: 'Men', value: 'men', icon: '👨' },
                    { label: 'Women', value: 'women', icon: '👩' },
                    { label: 'Unisex', value: 'unisex', icon: '👥' }
                ]
            },
            {
                id: 'vibe',
                question: 'Where will you wear this?',
                options: [
                    { label: 'Night Out', value: 'night', icon: '🌙' },
                    { label: 'Daily Comfort', value: 'comfort', icon: '🛋️' },
                    { label: 'Professional / Office', value: 'office', icon: '🏢' },
                    { label: 'Adventure / Travel', value: 'travel', icon: '🗺️' }
                ]
            }
        ];

        $('.find-my-style').on('click', function () {
            $('#style-quiz-modal').modal('openModal');
            resetQuiz();
        });

        $(document).on('click', '.start-quiz', function () {
            nextStep();
        });

        $(document).on('click', '.quiz-option', function () {
            var value = $(this).data('value');
            var key = questions[currentStep - 1].id;
            answers[key] = value;

            $(this).addClass('selected').siblings().removeClass('selected');

            setTimeout(function () {
                nextStep();
            }, 300);
        });

        function nextStep() {
            if (currentStep < questions.length) {
                renderQuestion(questions[currentStep]);
                currentStep++;
                updateProgress();
            } else {
                finishQuiz();
            }
        }

        function renderQuestion(q) {
            var html = '<div class="quiz-question-step">';
            html += '<h3>' + q.question + '</h3>';
            html += '<div class="quiz-options-grid">';
            q.options.forEach(function (opt) {
                html += '<div class="quiz-option" data-value="' + opt.value + '">';
                html += '<span class="quiz-icon">' + opt.icon + '</span>';
                html += '<span class="quiz-label">' + opt.label + '</span>';
                html += '</div>';
            });
            html += '</div></div>';
            $('#quiz-content').fadeOut(200, function () {
                $(this).html(html).fadeIn(200);
            });
        }

        function updateProgress() {
            var percent = (currentStep / questions.length) * 100;
            $('#quiz-progress').css('width', percent + '%');
        }

        function resetQuiz() {
            currentStep = 0;
            answers = {};
            $('#quiz-progress').css('width', '0%');
            $('#quiz-content').html($('.quiz-intro').clone());
        }

        function finishQuiz() {
            $('#quiz-content').html('<div class="quiz-loading"><h4>Finding your match...</h4><div class="loader-dots"><span></span><span></span><span></span></div></div>');

            var query = answers.style + ' ' + answers.color + ' ' + answers.gender;
            var redirectUrl = config.ajaxUrl + '?q=' + encodeURIComponent(query);

            setTimeout(function () {
                window.location.href = redirectUrl;
            }, 1500);
        }
    };
});
