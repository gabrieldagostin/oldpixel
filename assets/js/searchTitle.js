function searchTitle() {
        const termo = document.getElementById("inputTitle").value;

        if (termo.length === 0) {
            document.getElementById("results").innerHTML = "";
            return;
        }

        fetch("../process/autocompletegame.php?query=" + encodeURIComponent(termo))
            .then(response => response.json())
            .then(data => {
                let sugestoesHTML = "";

                data.forEach(item => {
                    const partes = item.split("|"); 
                    const id = partes[0];
                    const title = partes[1];

                    const titleSafe = title.replace(/'/g, "\\'");

                    sugestoesHTML += `
                        <div class="results" onclick="selecionarNome('${titleSafe}')">
                ${title}
                        </div>
                    `;
                });

                document.getElementById("results").innerHTML = sugestoesHTML;
            })
            .catch(err => console.error("Erro:", err));
    }

    function selecionarNome(title) {
        document.getElementById("inputTitle").value = title;
        document.getElementById("results").innerHTML = "";
    }