<!DOCTYPE html>
<html>
<head>
    <meta charset="ISO-8859-1">
    <meta name="viewport" content="width=device-width, initial scale=1">
    <title>My Portofolio</title>

    <style type="text/css">
        /* declarator*/
        body{
            color:white;
        }
        h1{
            text-align: center;
        }
        #title{
            font-size:1.2em;
        }
        .table-container{
            width:100%
            display:flex;

            justify-content: center;
        }
        .project-table{
            width:"80%"; border:2px solid;
        }
        td{
            border:2px solid;
        }
        .project-discription{
            width:70%;
        }
        .project-image{
            width=30%;
            text-align:center;    
        }
        iframe{
            width:auto;

        }
        .news-tag{
            background-color:red;
            width:10%;
            position: absolute;
            top:10px;
            left:-1%;
            transform: rotate(-45deg);

            animation-name: myanimation;
            animation-duration:4s;
            animation-iteration-count: infinite;
        
        }
        @keyframes myanimation{
            0% {background-color:red;}
            25%{background-color:yellow;}
            50%{background-color:pink;}
            100%{background-color:blue;}
        }
        .news-tag-row{
            position: relative;
        }
        .p-title{
            color:red;
            will-change: transform;
            transition: transform 0.3s;
        }
        .p-title:hover{
            transform: translate(10%)scale(1.2)
        }
        </style>
</head>
<body bgcolor="#4a4740">

<img src="TAB_allwhite.png"width="25%">

<h1 id="title">My Projects</h1>
<hr>
<div class="table-container">
    <table class="project-table">
    <tr class="news-tag-row">
        
        <td class="project-discription">
            <h3 class="p-title">Project Title </h3>
            <div class="news-tag">News</div>
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quam obcaecati porro enim dolorem iste, 
        tempore qui voluptatibus nemo ex magni ad deleniti doloremque fugiat commodi omnis impedit ratione aut.
        Veritatis?</td>
        <td class="project-image"><img src="https://placehold.co/300x200"></td>
    </tr>
    <tr>
        <td class="project-discription">Lorem ipsum dolor sit amet consectetur adipisicing elit. Adipisci inventore esse quaerat reiciendis aut
         hic eaque, sapiente cum similique repudiandae modi assumenda harum ut quos velit provident maiores earum soluta.
    </td>
        <td class="project-image">
            <iframe width="560" height="315" src="https://www.youtube.com/embed/H764YiYKV_g?si=w9EnXg8KxtSwK-Yh" title
            ="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope;
            picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </tr>
        
    
    </table>
<table border=2>
    <thead>
        <th>Project</th>
        <th>Project</th>
    </thead>
    <tbody>
        <tr>
            <td>Comp1INTRO</td>
            <td>September 2025</td>
        </tr>
        <tr>
            <td><a href="project.py">My amazing python code!</a>
            <td> 2026</td>
        </tr>
</table>

<h2>My skills</h2>
<ol>
    <li>Python Expert</li>
    <li>Linux Expert</li>
</ol>
<video controls src="examplevid.mp4" width="40%">

</video>



<h3>My favourite movies</h3>
<ul>
    <li>titanic</li>
</ul>
</body>
</html>