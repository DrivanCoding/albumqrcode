<?= $this->extend('layout/dashmenu') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- Bouton pour ouvrir le modal d'ajout -->
    <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#addUserModal">
        Ajouter un utilisateur
    </button>

    <!-- Table des utilisateurs -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des Utilisateurs</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Profil</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user) : ?>
                            <tr>
                                <td><?= $user['idUser']; ?></td>
                                <td><?= $user['nomuser']; ?></td>
                                <td><?= $user['emailuser']; ?></td>
                                <td><?= $user['teluser']; ?></td>
                                <td>
                                    <?php
                                    $profiles = [
                                        '1' => "Administrateur",
                                        '2' => "Personnel",
                                        '3' => "Utilisateur"
                                    ];
                                    echo $profiles[$user['profiluser']] ?? 'Inconnu';
                                    ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-primary btn-sm edit-btn" 
                                        data-id="<?= $user['idUser'] ?>"
                                        data-nom="<?= $user['nomuser'] ?>"
                                        data-email="<?= $user['emailuser'] ?>"
                                        data-tel="<?= $user['teluser'] ?>"
                                        data-profil="<?= $user['profiluser'] ?>"
                                        data-toggle="modal" 
                                        data-target="#editUserModal">
                                        Modifier
                                    </button>
                                    <a href="/user/delete/<?= $user['idUser']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour ajout -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Ajouter un utilisateur</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('/user/create') ?>" method="post" id="userFormadd">
                    <div class="form-group">
                        <label for="nomuser">Nom</label>
                        <input type="text" class="form-control" id="nomuser" name="nomuser" required>
                    </div>
                    <!-- Suppression du champ prénom puisque la table ne le contient plus -->
                    <div class="form-group">
                        <label for="emailuser">Email</label>
                        <input type="email" class="form-control" id="emailuser" name="emailuser" required>
                    </div>
                    <div class="form-group">
                        <label for="teluser">Téléphone</label>
                        <input type="tel" class="form-control" id="teluser" name="teluser" required>
                    </div>
                    <div class="form-group">
                        <label for="pwd">Mot de passe</label>
                        <input type="password" class="form-control" id="pwd" name="pwd" required>
                    </div>
                    <div class="form-group">
                        <label for="profiluser">Profil</label>
                        <select class="form-control" id="profiluser" name="profiluser" required>
                            <option value="1">Administrateur</option> 
                            <option value="2">Personnel</option>
                            <option value="3">Client</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal unique pour modification -->
<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Modifier l'utilisateur</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" method="post" action="<?= base_url('/user/update/') ?>" enctype="multipart/form-data">
                    <input type="hidden" id="edit_id" name="idUser" required>
                    <div class="form-group">
                        <label for="edit_nom">Nom</label>
                        <input type="text" class="form-control" id="edit_nom" name="nomuser" required>
                    </div>
                    <!-- Suppression du champ prénom -->
                    <div class="form-group">
                        <label for="edit_email">Email</label>
                        <input type="email" class="form-control" id="edit_email" name="emailuser" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_tel">Téléphone</label>
                        <input type="tel" class="form-control" id="edit_tel" name="teluser" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_profil">Profil</label>
                        <select class="form-control" id="edit_profil" name="profiluser" required>
                            <option value="1">Administrateur</option>
                            <option value="2">Personnel</option>
                            <option value="3">Client</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Script pour gérer le remplissage de la modal
    document.addEventListener('DOMContentLoaded', function() {
        // Écouteur pour les boutons d'édition
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const nom = this.dataset.nom;
                const email = this.dataset.email;
                const tel = this.dataset.tel;
                const profil = this.dataset.profil;

                // Remplir les champs du formulaire
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nom').value = nom;
                document.getElementById('edit_email').value = email;
                document.getElementById('edit_tel').value = tel;
                document.getElementById('edit_profil').value = profil;

                // Mettre à jour l'action du formulaire
                document.getElementById('editForm').action = `<?= base_url('/user/update/') ?>${id}`;
            });
        });

        // Gestion des formulaires AJAX (si nécessaire)
        execute_form_ajax("userFormadd");
        execute_form_ajax("editForm");
    });
</script>

<?= $this->endSection() ?>
