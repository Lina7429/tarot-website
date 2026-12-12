<script>
    // 1. Create the <div> and <p> elements
const div = document.createElement('div');
const p = document.createElement('p');

// 2. Add text to the <p> element
p.textContent = 'Hello, this is a paragraph inside a div.';

// 3. Optional: Add a class or ID to the div
div.className = 'my-container';

// 4. Put the <p> inside the <div>
div.appendChild(p);

// 5. Add the <div> to the webpage (e.g., inside <body>)
document.body.appendChild(div);
</script>

<body>
    
</body>