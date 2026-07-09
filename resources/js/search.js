document.addEventListener('DOMContentLoaded', function () {
    const searchForm = document.getElementById('search-form');

    if (searchForm) {
        searchForm.addEventListener('submit', function (event) {
            event.preventDefault();

            const formData = new FormData(searchForm);

            fetch(`/search?}`)
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                });
        });
    }
});
