document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("searchText");
    const resultsDiv = document.getElementById("results");

    const API_KEY = "d808d727a0584bf589770e501a928efd";

    function safeMap(array, fn) {
        if (!Array.isArray(array) || array.length === 0) return "N/A";
        return (
            array
                .filter((item) => item != null)
                .map(fn)
                .filter(Boolean)
                .join(", ") || "N/A"
        );
    }

    async function searchGames(query) {
        if (!query.trim()) {
            resultsDiv.innerHTML = "";
            return;
        }

        const url = `https://api.rawg.io/api/games?search=${encodeURIComponent(
            query
        )}&key=${API_KEY}`;

        try {
            const response = await fetch(url);
            const data = await response.json();

            resultsDiv.innerHTML = "";

            data.results.forEach((game) => {
                console.log("Jogo retornado:", game);
                if (!game || !game.name || !game.id) return;

                const div = document.createElement("div");
                div.classList.add("result-item");
                div.textContent = game.name;

                div.addEventListener("click", () => {
                    loadGameDetails(game.id);
                    searchInput.value = game.name;
                    resultsDiv.innerHTML = "";
                });

                resultsDiv.appendChild(div);
            });
        } catch (error) {
            console.error("Erro na busca:", error);
        }
    }

    async function loadGameDetails(gameId) {
        const url = `https://api.rawg.io/api/games/${gameId}?key=${API_KEY}`;

        try {
            const response = await fetch(url);
            const game = await response.json();

            document.getElementById("game-name").value = game.name || "N/A";
            document.getElementById("game-rawg-id").value = game.id || "N/A";

            document.getElementById("game-genres").value = safeMap(
                game.genres,
                (g) => g.name
            );
            document.getElementById("game-platforms").value = safeMap(
                game.platforms,
                (p) => p.platform?.name
            );
            document.getElementById("game-developers").value = safeMap(
                game.developers,
                (d) => d.name
            );
            document.getElementById("game-publishers").value = safeMap(
                game.publishers,
                (p) => p.name
            );

            const fullDescription = game.description_raw || "";
            const englishOnly = fullDescription.split(/Español/i)[0].trim();

            document.getElementById('game-description').value = englishOnly || "N/A";

            document.getElementById("game-released").value = game.released || "N/A";
            document.getElementById("game-cover-url").value =
                game.background_image || "N/A";
        } catch (error) {
            console.error("Erro ao carregar detalhes:", error);
        }
    }

    searchInput.addEventListener("input", () => {
        searchGames(searchInput.value);
    });


});
