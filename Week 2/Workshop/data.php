<?php

$learningPath = [
    [
        "title" => "Learn HTML structure",
        "description" => "Headings, lists, links, images and semantic elements like header, main and section.",
        "weeks" => 1
    ],
    [
        "title" => "Style your pages with CSS",
        "description" => "Selectors, the box model, colours, typography and custom properties.",
        "weeks" => 2
    ],
    [
        "title" => "Make layouts responsive",
        "description" => "Flexbox for rows and columns, Grid for page layouts, media queries for small screens.",
        "weeks" => 2
    ],
    [
        "title" => "Add interactivity with JavaScript",
        "description" => "Variables, functions, the DOM and events, so your pages react to the user.",
        "weeks" => 3
    ],
    [
        "title" => "Deploy a project online",
        "description" => "Put your work on GitHub and publish it so anyone can visit it.",
        "weeks" => 1
    ]
];


$resources = [
    [
        "name" => "MDN Web Docs",
        "url" => "https://developer.mozilla.org/",
        "description" => "The reference for web technologies.",
        "type" => "Reference"
    ],
    [
        "name" => "freeCodeCamp",
        "url" => "https://www.freecodecamp.org/",
        "description" => "Free interactive coding lessons.",
        "type" => "Interactive"
    ],
    [
        "name" => "CSS-Tricks Flexbox Guide",
        "url" => "https://css-tricks.com/snippets/css/a-guide-to-flexbox/",
        "description" => "A visual cheat sheet for Flexbox.",
        "type" => "Cheat sheet"
    ]
];


$courses = [
    [
        "title" => "Web Development Basics",
        "description" => "Learn how HTML, CSS, and JavaScript work together to build modern websites.",
        "image" => "images/web-dev.webp",
        "alt" => "Laptop screen showing HTML and CSS code in an editor",
        "category" => ["Level" => "Beginner", "Length" => 6],
        "details" => ["8 modules", "Includes a final project"],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn"
    ],
    [
        "title" => "Study Skills and Time Management",
        "description" => "Build habits that help you plan assignments, avoid last-minute stress, and retain what you learn.",
        "image" => "images/study-skills.webp",
        "alt" => "Open notebook and planner on a desk",
        "category" => ["Level" => "Beginner", "Length" => 4],
        "details" => ["5 modules", "Printable planners"],
        "link" => "https://www.coursera.org/learn/learning-how-to-learn"
    ],
    [
        "title" => "Data Structures and Algorithms",
        "description" => "Understand arrays, trees, and graphs, and learn how to analyse the efficiency of your code.",
        "image" => "images/algorithms.webp",
        "alt" => "Diagram of a tree data structure",
        "category" => ["Level" => "Intermediate", "Length" => 10],
        "details" => ["10 modules", "Weekly problem sets"],
        "link" => "https://www.khanacademy.org/computing/computer-science/algorithms"
    ],
    [
        "title" => "Server-Side Development with PHP",
        "description" => "Store data in arrays, loop over it, and build pages that change with every request.",
        "image" => "images/php.webp",
        "alt" => "Abstract illustration of code lines on a dark panel",
        "category" => ["Level" => "Intermediate", "Length" => 8],
        "details" => ["8 modules", "Hands-on workshops"],
        "link" => "https://www.php.net/manual/en/"
    ],
    [
        "title" => "Advanced JavaScript",
        "description" => "Go deeper with closures, asynchronous code, modules, and working with APIs.",
        "image" => "images/javascript.webp",
        "alt" => "Abstract illustration of nested curly braces",
        "category" => ["Level" => "Advanced", "Length" => 8],
        "details" => ["9 modules", "API project"],
        "link" => "https://developer.mozilla.org/en-US/docs/Web/JavaScript"
    ],
    [
        "title" => "Software Architecture and Design Patterns",
        "description" => "Learn how to structure larger applications so they stay easy to change and test.",
        "image" => "images/architecture.webp",
        "alt" => "Abstract illustration of connected boxes forming a system diagram",
        "category" => ["Level" => "Advanced", "Length" => 10],
        "details" => ["10 modules", "Case studies"],
        "link" => "https://refactoring.guru/design-patterns"
    ]
];
?>