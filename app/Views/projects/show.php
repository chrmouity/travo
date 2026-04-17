<section class="space-y-6">
    <div class="rounded-3xl bg-white p-8 shadow-lg ring-1 ring-slate-200">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Fiche chantier</p>
                <h1 class="mt-2 text-3xl font-bold text-slate-900"><?php echo htmlspecialchars($project['title']); ?></h1>
                <p class="mt-4 max-w-3xl leading-8 text-slate-600"><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
            </div>

            <span class="inline-flex w-fit rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">
                <?php echo htmlspecialchars($project['status']); ?>
            </span>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <h2 class="text-xl font-bold text-slate-900">Progression</h2>

            <div class="mt-5 h-4 w-full rounded-full bg-slate-200">
                <div class="h-4 rounded-full bg-blue-600" style="width: <?php echo (int) $project['progress']; ?>%;"></div>
            </div>

            <p class="mt-3 text-sm text-slate-600">Avancement global : <strong><?php echo (int) $project['progress']; ?>%</strong></p>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <h2 class="text-xl font-bold text-slate-900">Informations</h2>

            <ul class="mt-4 space-y-3 text-slate-600">
                <li><strong>ID :</strong> <?php echo (int) $project['id']; ?></li>
                <li><strong>Statut :</strong> <?php echo htmlspecialchars($project['status']); ?></li>
                <li><strong>Titre :</strong> <?php echo htmlspecialchars($project['title']); ?></li>
            </ul>
        </div>
    </div>

    <section class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Décisions</h2>
                <p class="mt-2 text-slate-600">Workflow métier du chantier : brouillon, validation, approbation, rejet, annulation.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/decisions" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Voir toutes les décisions</a>
                <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/decisions/create" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Nouvelle décision</a>
            </div>
        </div>

        <?php if (empty($decisions)): ?>
            <p class="mt-6 text-slate-600">Aucune décision pour ce chantier.</p>
        <?php else: ?>
            <div class="mt-6 space-y-4">
                <?php foreach ($decisions as $decision): ?>
                    <article class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900"><?php echo htmlspecialchars($decision['title']); ?></h3>
                                <p class="mt-1 text-sm text-slate-500">Le <?php echo htmlspecialchars($decision['created_at']); ?></p>
                            </div>
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-slate-200"><?php echo htmlspecialchars($decisionLabels[$decision['status']] ?? $decision['status']); ?></span>
                        </div>
                        <div class="mt-4">
                            <a href="<?php echo BASE_URL; ?>/decisions/<?php echo (int) $decision['id']; ?>" class="inline-flex rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">Voir le détail</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="mt-10">
        <h2 class="text-2xl font-bold text-slate-900">Photos</h2>

        <?php if (empty($photos)): ?>
            <p class="mt-4 text-slate-600">Aucune photo.</p>
        <?php else: ?>
            <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($photos as $photo): ?>
                    <article class="rounded-2xl bg-white p-4 shadow ring-1 ring-slate-200">
                        <img
                            src="<?php echo BASE_URL; ?>/../storage/uploads/<?php echo htmlspecialchars($photo['stored_name']); ?>"
                            alt="<?php echo htmlspecialchars($photo['original_name']); ?>"
                            class="h-56 w-full rounded-xl object-cover"
                        >

                        <div class="mt-4 flex items-center justify-between gap-3">
                            <p class="truncate text-sm text-slate-600"><?php echo htmlspecialchars($photo['original_name']); ?></p>

                            <form action="<?php echo BASE_URL; ?>/media/<?php echo (int) $photo['id']; ?>/delete" method="POST">
                                <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">Supprimer</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="mt-10">
        <h2 class="text-2xl font-bold text-slate-900">Documents</h2>

        <?php if (empty($documents)): ?>
            <p class="mt-4 text-slate-600">Aucun document.</p>
        <?php else: ?>
            <div class="mt-6 space-y-4">
                <?php foreach ($documents as $document): ?>
                    <article class="rounded-2xl bg-white p-4 shadow ring-1 ring-slate-200">
                        <div class="flex items-center justify-between gap-4">
                            <a href="<?php echo BASE_URL; ?>/../storage/uploads/<?php echo htmlspecialchars($document['stored_name']); ?>" target="_blank" class="font-medium text-blue-600 hover:underline">
                                <?php echo htmlspecialchars($document['original_name']); ?>
                            </a>

                            <form action="<?php echo BASE_URL; ?>/media/<?php echo (int) $document['id']; ?>/delete" method="POST">
                                <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">Supprimer</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <div class="grid gap-6 md:grid-cols-2">
        <form action="<?php echo BASE_URL; ?>/media/store" method="POST" enctype="multipart/form-data" class="space-y-4 rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <input type="hidden" name="entity_type" value="project">
            <input type="hidden" name="entity_id" value="<?php echo (int) $project['id']; ?>">
            <input type="hidden" name="category" value="photo">
            <h2 class="text-xl font-bold text-slate-900">Ajouter une photo</h2>
            <input type="file" name="file" class="block w-full rounded-xl border border-slate-300 px-4 py-3">
            <button type="submit" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">Ajouter une photo</button>
        </form>

        <form action="<?php echo BASE_URL; ?>/media/store" method="POST" enctype="multipart/form-data" class="space-y-4 rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <input type="hidden" name="entity_type" value="project">
            <input type="hidden" name="entity_id" value="<?php echo (int) $project['id']; ?>">
            <input type="hidden" name="category" value="document">
            <h2 class="text-xl font-bold text-slate-900">Ajouter un document PDF</h2>
            <input type="file" name="file" class="block w-full rounded-xl border border-slate-300 px-4 py-3">
            <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700">Ajouter un document</button>
        </form>
    </div>

    <div class="flex flex-wrap gap-4">
        <a href="<?php echo BASE_URL; ?>/projects" class="inline-flex rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Retour à la liste</a>

        <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/updates" class="inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Voir les updates</a>

        <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/edit" class="inline-flex rounded-xl bg-amber-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-amber-600">Modifier le projet</a>

        <form action="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/delete" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce projet ?');">
            <button type="submit" class="inline-flex rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">Supprimer le projet</button>
        </form>
    </div>
</section>
