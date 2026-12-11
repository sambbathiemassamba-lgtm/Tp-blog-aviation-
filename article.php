<!-- L'entete du site  -->
<?php require_once 'header.php'?>

    <div class="container article">
        <div class="row">
            <form method="post" action="">
                <div class="col-sm-10">
                    <input type="text" name="query" placeholder="Rechercher un article ...">
                </div>
                <div class="col-sm-2">
                    <input type="submit" value="OK!">
                </div>
            </form>
        </div>
        <div class="row">
            <article>
                <div class="col-sm-5">
                    <img src="https://placeimg.com/640/480/people" alt="https://placeimg.com/640/480/people">
                </div>
                <div class="col-sm-7">
                    <p class="date">Posté le <time datetime="2015-10-20 20:29">20 octobre 2015 à 20:29</time></p>
                    <h1>Title</h1>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Libero totam, nobis numquam incidunt consequatur nihil sit laborum! Autem numquam magnam veritatis praesentium nemo, blanditiis quaerat distinctio modi veniam itaque debitis. Beatae repudiandae cupiditate, magni hic sequi accusamus. Alias et maiores quidem quam possimus numquam ullam, non consectetur voluptas quo? Nulla ipsa neque aliquam, reprehenderit voluptate quisquam, nisi quas dolor placeat ab magnam fugit nam esse pariatur voluptatem repellat! Nostrum cumque quos necessitatibus ipsum reiciendis itaque ad tempora reprehenderit eius saepe esse illum consequatur accusamus aspernatur voluptas fugiat quo accusantium architecto, enim. Perferendis qui obcaecati, doloremque. Repellat dolores modi molestiae, et molestias at sunt consequuntur aut. Distinctio ratione voluptatem, eaque necessitatibus vel voluptas debitis. Commodi ut iusto libero alias corporis nesciunt nulla, id fugiat quis est explicabo perferendis aliquam numquam veniam odit, qui nihil vitae deserunt consequatur unde deleniti, porro. Fugiat, excepturi doloremque deserunt et asperiores amet est! Quod, animi, delectus.</p>
                </div>
            </article>
        </div>
    </div>
    <div class="container commentaires">
        <div class="row">
            <div class="col-xs-12">
                <h1>Commentaires (3)</h1>
            </div>
        </div>
        <div class="row commentaire">
            <div class="col-xs-12">
                <p class="date">Posté par Pseudo le <time datetime="2015-10-20 20:29">20 octobre 2015 à 20:29</time> :</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam deserunt, necessitatibus reprehenderit asperiores quaerat reiciendis minus totam rerum quis aliquam laborum laboriosam deleniti inventore dolor debitis recusandae, dolorum doloribus! Laborum.</p>
            </div>
        </div>
        <div class="row commentaire">
            <div class="col-xs-12">
                <p class="date">Posté par Pseudo le <time datetime="2015-10-20 20:29">20 octobre 2015 à 20:29</time> :</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam deserunt, necessitatibus reprehenderit asperiores quaerat reiciendis minus totam rerum quis aliquam laborum laboriosam deleniti inventore dolor debitis recusandae, dolorum doloribus! Laborum.</p>
            </div>
        </div>
        <div class="row commentaire">
            <div class="col-xs-12">
                <p class="date">Posté par Pseudo le <time datetime="2015-10-20 20:29">20 octobre 2015 à 20:29</time> :</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam deserunt, necessitatibus reprehenderit asperiores quaerat reiciendis minus totam rerum quis aliquam laborum laboriosam deleniti inventore dolor debitis recusandae, dolorum doloribus! Laborum.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <form method="post" action="">
                    <!--<div class="row">
                        <div class="col-xs-12">
                            <div class="message erreur">Ici j'affiche un message d'erreur !</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="message confirmation">Ici j'affiche un message de confirmation !</div>
                        </div>
                    </div>-->
                    <textarea name="commentaire" placeholder="Votre commentaire *"></textarea>
                    <input type="submit" value="Commenter">
                </form>
            </div>
        </div>
<!-- Le pied du site -->
 <?php require_once 'footer.php' ?>