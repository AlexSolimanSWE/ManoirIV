@extends('layouts.app')

@section('content')
<div class="container content-box">
    <h1>À propos du Manoir IV</h1>
   <p class="style_text_align_justify">
        Manoir IV a été construit en 1980-1981 et enregistré à Montréal 
		en 1981. Sa structure est entièrement en béton armé. Dès le départ, sa vocation a été d’être 
		un édifice de logements en copropriété. Il compte actuellement 185 logements répartis 
		sur 16 étages. Quelques logements sont en location, 
		mais la vaste majorité appartient à des propriétaires occupants.<br />
    </p>
	<p>Située au cœur de Saint-Laurent, la résidence à l’ambiance familiale 
		offre un cadre de vie paisible, sécuritaire et distingué, le tout dans 
		une ambiance des plus chaleureuses grâce à une vie communautaire 
		participative ainsi que des administrateurs et employés compétents et 
		dévoués. </p>
	<p>Une multitude de services et installations sont offertes : une salle 
		d’exercice, une piscine intérieure, un SPA, une salle de jeu et une 
		salle de réception où il est agréable de retrouver familles et amis. </p>
	<p>Les administrateurs espèrent que les renseignements qui suivent dans 
		ce site vous feront mieux connaitre, apprécier l’aspect communautaire 
		inhérent à la vie en copropriété et respecter les règlements en vigueur 
		dans notre déclaration. Vous y trouverez tous les renseignements de base 
		pour aborder certains besoins ou répondre à certaines questions 
		relativement à la vie dans le Manoir IV. Il vous permet par exemple de 
		mieux connaitre le contenu de notre Déclaration de copropriété qui est 
		composée selon les prescriptions du chapitre 3 du Code civil du Québec 
		sur la copropriété divise. Elle définit la destination de l’immeuble, 
		décrit les fractions de propriété et établit les règlements de 
		fonctionnement de la copropriété au quotidien. </p>
	<p>Les administrateurs et les employés veillent à apporter la plus 
		grande qualité de vie ainsi que tout le soutien nécessaire afin de 
		préserver la joie de vivre en famille et disposer des lieux de 
		socialisation privilégiés pour nos résidents. </p>
	<p>Le Manoir IV vous souhaite la plus cordiale bienvenue. </p>
</div>
@endsection

<style>
body {
    margin: 0;
    padding: 0;
    background: url('{{ asset("assets/manoir1.png") }}') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
}

.content-box {
    background: rgba(255, 255, 255, 0.8); /* semi-transparent white */
    padding: 20px;
    border-radius: 10px;
    margin-top: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
</style>
