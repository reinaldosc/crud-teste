document.addEventListener("DOMContentLoaded", () => {

    const tabela = document.getElementById("tabela")
    document.getElementById("formUser").addEventListener("submit", (e) => {
        e.preventDefault()

        $.ajax({
            url: "../../public/index.php?action=save",
            type: "POST",
            data: new FormData(document.getElementById("formUser")),
            dataType: "json",
            contentType: false,
            processData: false,

            success: function (response) { 
                response.success != null ? "" : $('#modalUsuario').modal('hide');
                alert(response.message)
                atualizarTabela()
                
            }
        })
    })

    tabela.addEventListener("click", (e) => {
        let id = e.target.getAttribute("idUser")
        let dados = e.target.getAttribute("dados")
        if (id != null) {
            if (confirm("Deseja realmente excluir o usuario de id = " + id + "?")) {
                $.ajax({
                    url: "../../public/index.php?action=delete",
                    type: "POST",
                    dataType: "json",
                    data: { id: id },

                    success: function (response) {
                        alert(response.message)
                        atualizarTabela();
                    }
                })
            }
        } else if (dados != null) {
            user = JSON.parse(dados)
            $("#id")[0].value = user.id
            $("#nome")[0].value = user.nome
            $("#email")[0].value = user.email
        }
    })

    function atualizarTabela() {
        $.ajax({
            url: "../../public/index.php?action=list",
            type: "GET",

            success: function (response) {
                response = JSON.parse(response)

                tabela.innerHTML = ""

                response.forEach(user => {
                    linha = tabela.insertRow();

                    linha.insertCell(0).innerHTML = user.id
                    linha.insertCell(1).innerHTML = user.nome
                    linha.insertCell(2).innerHTML = user.email
                    linha.insertCell(3).innerHTML = `<img src="https://cdn-icons-png.flaticon.com/512/1159/1159633.png" data-bs-toggle="modal" data-bs-target="#modalUsuario" dados='${JSON.stringify(user)}'  style="width: 30px;">`;
                    linha.insertCell(4).innerHTML = `<img src="https://cdn-icons-png.flaticon.com/512/1345/1345874.png" style="width: 30px;" idUser=${user.id}>`;

                })

            }
        })
    }
    const modalUsuario = document.getElementById('modalUsuario');
    modalUsuario.addEventListener('hidden.bs.modal', function () {
        $("#id")[0].value = ""
        $("#nome")[0].value = ""
        $("#email")[0].value = ""
    });
    atualizarTabela()

})