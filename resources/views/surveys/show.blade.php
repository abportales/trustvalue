<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Surveys') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="card-body">
                        <div class="row p-2">
                            <div class="col-12">
                                <p><strong> Your surveys</strong></p>
                                <ul id="surveys" class="list-unstyled overflow-auto" style="height: 45vh">
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        <script type="module">
            // document.onreadystatechange = function() {
            //     if (document.readyState === 'complete') {
            const surveysElement = document.getElementById('surveys');

            window.axios.get('/api/surveys', {
                headers: {
                    Authorization: `Bearer 2|wn8L8itoQYDcj7u4qpas3sb2cerMefArW3dk3yuf`
                    // Authorization: `Bearer 15|X3Ds7qsmeEp4MC0x2O72ju6svwNYHu43i8UX4Rwa`
                }
            }).then((response) => {
                // console.log(response);
                let surveys = response.data.data.data;

                console.log(surveys);
                surveys.forEach((survey, index) => {
                    let element = document.createElement('li');

                    element.setAttribute('id', survey.id);
                    element.innerText = survey.name;

                    survey.questions.forEach((question, index) => {
                        let elementQues = document.createElement('li');

                        elementQues.setAttribute('id', question.id);
                        elementQues.innerText = question.name;
                        element.appendChild(elementQues);
                    });
                    surveysElement.appendChild(element);
                });
            });
            // tiempo real
            Echo.private("surveys.{{ auth()->user()->id }}")
                .listen('SurveyCreated', (e) => {
                    console.log('surveycreated');
                    let element = document.createElement('li');
                    element.setAttribute('id', e.survey.id);
                    element.innerText = e.survey.name;
                    element.classList.add('text-red-400');
                    e.survey.questions.forEach((question, index) => {
                        let elementQues = document.createElement('li');

                        elementQues.setAttribute('id', question.id);
                        elementQues.innerText = question.name;
                        element.appendChild(elementQues);
                    });
                    surveysElement.appendChild(element);
                }).listen('SurveyUpdated', (e) => {
                    let element = document.getElementById(e.survey.id);
                    element.setAttribute('id', e.survey.id);
                    element.innerText = e.survey.name;
                    element.classList.remove('text-red-400');
                    element.classList.add('text-blue-400');
                    e.survey.questions.forEach((question, index) => {
                        let elementQues = document.createElement('li');
                        elementQues.setAttribute('id', question.id);
                        elementQues.innerText = question.name;
                        element.appendChild(elementQues);
                    });
                    surveysElement.appendChild(element);
                }).listen('SurveyDeleted', (e) => {
                    let element = document.getElementById(e.survey.id);
                    element.parentNode.removeChild(element);
                })
            //     }
            // }
        </script>
    @endpush

</x-app-layout>
