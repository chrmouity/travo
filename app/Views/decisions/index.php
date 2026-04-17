<section class="space-y-8">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Décisions chantier</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900"><?php echo htmlspecialchars($project['title']); ?></h1>
            <p class="mt-3 text-slate-600">Toutes les décisions rattachées à ce chantier.</p>
        </div>

        <div class="flex gap-3">
            <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Retour au chantier</a>
            <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/decisions/create" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Nouvelle décision</a>
        </div>
    </div>

    <div class="space-y-4">
        <?php if (empty($decisions)): ?>
            <div class="rounded-2xl bg-white p-6 shadow ring-1 ring-slate-200">
                <p class="text-slate-600">Aucune décision pour ce chantier.</p>
            </div>
        <?php else: ?>
            <?php foreach ($decisions as $decision): ?>
                <article class="rounded-2xl bg-white p-6 shadow ring-1 ring-slate-200">
                    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900"><?php echo htmlspecialchars($decision['title']); ?></h2>
                            <p class="mt-2 text-sm text-slate-600">Auteur : <?php echo htmlspecialchars($decision['author_name']); ?></p>
                            <p class="mt-1 text-sm text-slate-500">Créée le <?php echo htmlspecialchars($decision['created_at']); ?></p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700"><?php echo htmlspecialchars($decisionLabels[$decision['status']] ?? $decision['status']); ?></span>
                    </div>

                    <p class="mt-4 leading-7 text-slate-600"><?php echo nl2br(htmlspecialchars($decision['description'])); ?></p>

                    <div class="mt-5">
                        <a href="<?php echo BASE_URL; ?>/decisions/<?php echo (int) $decision['id']; ?>" class="inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">Voir le détail</a>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
