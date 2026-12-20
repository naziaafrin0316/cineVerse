
document.addEventListener("DOMContentLoaded", function () {

    const searchForm = document.getElementById("movieSearchForm");
    const searchInput = document.getElementById("movieSearchInput");
    const tableBody = document.getElementById("movieTableBody");
    const message = document.getElementById("movieSearchMessage");

    if (!searchForm || !searchInput || !tableBody || !message) {
        return;
    }

    let searchTimer;
    let currentRequest;

    function createCell(row, value) {

        const cell = document.createElement("td");

        cell.textContent = value ?? "Not specified";

        row.appendChild(cell);

        return cell;
    }


    function displayMovies(movies) {

        tableBody.innerHTML = "";

        if (movies.length === 0) {

            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 10;
            cell.textContent = "No movies found.";
            cell.style.textAlign = "center";

            row.appendChild(cell);
            tableBody.appendChild(row);

            return;
        }

        movies.forEach(function (movie) {

            const row = document.createElement("tr");

            createCell(row, movie.movie_id);

            const posterCell = document.createElement("td");

            if (movie.thumbnail) {

                const image = document.createElement("img");

                const filename = String(movie.thumbnail).split(/[\\/]/).pop();

                image.src =
                    "/cineVerse/cineVerse/views/assets/images/posters/"
                    + encodeURIComponent(filename);

                image.alt = "Movie Poster";
                image.width = 65;

                posterCell.appendChild(image);

            } else {

                posterCell.textContent = "No Poster";

            }

            row.appendChild(posterCell);

            createCell(row, movie.movie_name);
            createCell(row, movie.genre);
            createCell(row, movie.movie_duration);
            createCell(row, movie.release_date);
            createCell(row, movie.language);
            createCell(row, movie.movie_type);
            createCell(row, movie.movie_status);

            createCell(
                row,
                Number(movie.available) === 1 ? "Yes" : "No"
            );

            tableBody.appendChild(row);

        });

    }


    async function searchMovies() {

        if (currentRequest) {
            currentRequest.abort();
        }

        currentRequest = new AbortController();

        message.textContent = "Searching...";

        try {

            const url =
                "/cineVerse/cineVerse/controllers/searchMoviesAjax.php?search="
                + encodeURIComponent(searchInput.value.trim());

            const response = await fetch(url, {
                method: "GET",
                headers: {
                    "Accept": "application/json"
                },
                signal: currentRequest.signal
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || "Movie search failed.");
            }

            displayMovies(data.movies);

            message.textContent =
                data.movies.length + " movie(s) found.";

        }
        catch (error) {

            if (error.name === "AbortError") {
                return;
            }

            message.textContent = error.message;

        }

    }


    // Live Search
    searchInput.addEventListener("input", function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(searchMovies, 300);

    });


    // Search Button
    searchForm.addEventListener("submit", function (event) {

        event.preventDefault();

        clearTimeout(searchTimer);

        searchMovies();

    });

});
