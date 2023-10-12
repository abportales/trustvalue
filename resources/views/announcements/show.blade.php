<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Announcements') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="card-body">
                        <div class="row p-2">
                            <div class="col-12">
                                <p><strong> Your announcements</strong></p>
                                <ul id="announcements" class="list-unstyled overflow-auto" style="height: 45vh">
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
            const announcementsElement = document.getElementById('announcements');

            window.axios.get('/api/announcements', {
                headers: {
                    Authorization: `Bearer 3|cJGnnyogkjxUU50nk7GCoDUrSucpcNP6BnYnq558`
                    // Authorization: `Bearer 15|X3Ds7qsmeEp4MC0x2O72ju6svwNYHu43i8UX4Rwa`
                }
            }).then((response) => {
                // console.log(response);
                let announcements = response.data.data.data;

                announcements.forEach((announcement, index) => {
                    let element = document.createElement('li');

                    element.setAttribute('id', announcement.id);
                    element.innerText = announcement.title + '\n' + announcement.description + '\n' +
                        announcement.multimedia;

                    announcementsElement.appendChild(element);
                })
            });
            // tiempo real
            Echo.private("announcements.{{ auth()->user()->id }}")
                .listen('AnnouncementCreated', (e) => {
                    let element = document.createElement('li');
                    element.setAttribute('id', e.announcement.id);
                    element.innerText = e.announcement.title + '\n' + e.announcement.description + '\n' + e.announcement
                        .multimedia;
                    element.classList.add('text-red-400');
                    announcementsElement.appendChild(element);
                }).listen('AnnouncementUpdated', (e) => {
                    let element = document.getElementById(e.announcement.id);
                    element.setAttribute('id', e.announcement.id);
                    element.innerText = e.announcement.title + '\n' + e.announcement.description + '\n' + e.announcement
                        .multimedia;
                    element.classList.remove('text-red-400');
                    element.classList.add('text-blue-400');
                    announcementsElement.appendChild(element);
                }).listen('AnnouncementDeleted', (e) => {
                    let element = document.getElementById(e.announcement.id);
                    element.parentNode.removeChild(element);
                })
            //     }
            // }
        </script>
    @endpush

</x-app-layout>
