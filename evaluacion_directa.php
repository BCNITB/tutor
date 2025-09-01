<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluación Directa</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/custom.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Evaluación Directa</h1>
        <form>
            <div class="form-group">
                <label for="evaluacion">Criterio de evaluación</label>
                <select class="form-control" id="evaluacion">
                    <option value="cumple">Cumple</option>
                    <option value="no_cumple">No Cumple</option>
                    <option value="no_seguro">No Seguro</option>
                </select>
            </div>
            <button type="button" class="btn btn-primary" id="add-hallazgo" style="display: none;">Añadir hallazgo</button>
        </form>
    </div>

    <div class="modal fade" id="hallazgo-modal" tabindex="-1" role="dialog" aria-labelledby="hallazgo-modal-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="hallazgo-modal-label">Añadir Hallazgo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="hallazgo-form">
                        <div class="form-group">
                            <label for="hallazgo-titulo">Título</label>
                            <input type="text" class="form-control" id="hallazgo-titulo" required>
                        </div>
                        <div class="form-group">
                            <label for="hallazgo-descripcion">Descripción</label>
                            <textarea class="form-control" id="hallazgo-descripcion" rows="3" required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="save-hallazgo">Guardar Hallazgo</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('evaluacion').addEventListener('change', function() {
                var addHallazgoButton = document.getElementById('add-hallazgo');
                if (this.value === 'no_cumple' || this.value === 'no_seguro') {
                    addHallazgoButton.style.display = 'block';
                } else {
                    addHallazgoButton.style.display = 'none';
                }
            });

            document.getElementById('add-hallazgo').addEventListener('click', function() {
                $('#hallazgo-modal').modal('show');
            });
        });
    </script>
</body>
</html>