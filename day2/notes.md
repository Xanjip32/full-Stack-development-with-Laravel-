# 📒 Day 2 Notes — HTML Basics

---

## 1. Block Elements vs Inline Elements

### 🧱 Block Elements
- Takes the **full width** of the page (start to end)
- Always starts on a **new line**
- You can set **width and height** on them

**Examples:**
```html
<div>This box takes full width</div>
<p>This paragraph also takes full width</p>
<h1>I am a heading — full width!</h1>
```

> Think of it like: a **block** sitting on a road — it takes the whole road width, and the next block goes below it.

### 🔗 Inline Elements
- Takes **only the width it needs** (content width)
- Does **NOT** start on a new line — sits next to other elements
- You **cannot** set width/height on them

**Examples:**
```html
<span>I am small</span> <span>I sit next to it</span>
<a href="#">I am a link — inline</a>
<strong>I am bold — inline</strong>
```

> Think of it like: **letters in a sentence** — they just flow next to each other.

### 📊 Quick Comparison

| Feature            | Block Element           | Inline Element            |
|--------------------|---------------          |---------------           -|
| Width              | Full page               | Content only              |
| New line?          | ✅ Yes                  | ❌ No                    |
| Width/Height work? | ✅ Yes                  | ❌ No                    |
| Examples           | div, p, h1-h6, ul, form | span, a, strong, em, img  |

---

## 2. HTML Tree Structure 🌳

HTML works like a **family tree** — tags go **inside** other tags.

```
Parent
├── Child 1
└── Child 2
    └── Grandchild
```

### Example:
```html
<div>                  ← Parent
    <h1>Hello</h1>    ← Child of div
    <p>World</p>      ← Child of div
</div>
```

> **Rule:** The tag you open **first** is the parent. The tags inside it are **children**. Children must be **closed before** the parent closes.

---

## 3. Main Layout Tags & When to Use Them

Every webpage has a basic structure. Think of it like a **building**:

```
┌─────────────────────────┐
│        <header>         │  ← Logo, navigation, top bar
├─────────────────────────┤
│                         │
│        <main>           │  ← Main content of the page
│  ┌───────────────────┐  │
│  │    <section>      │  │  ← A section of content
│  └───────────────────┘  │
│                         │
├─────────────────────────┤
│        <footer>         │  ← Copyright, links, bottom info
└─────────────────────────┘
```

### 🔹 `<header>`
**What:** The **top part** of your page
**When to use:** Logo, navigation menu, title

```html
<header>
    <h1>My Website</h1>
    <nav>
        <a href="#">Home</a>
        <a href="#">About</a>
    </nav>
</header>
```

### 🔹 `<main>`
**What:** The **main content** of the page (only ONE per page)
**When to use:** Everything important — articles, products, forms, etc.

```html
<main>
    <section>
        <h2>About Us</h2>
        <p>We are a company...</p>
    </section>
</main>
```

### 🔹 `<section>`
**What:** A **group of related content** inside main
**When to use:** Divide your content into parts (About section, Services section, Contact section)

```html
<section>
    <h2>Our Services</h2>
    <p>We offer web design...</p>
</section>

<section>
    <h2>Contact Us</h2>
    <p>Email: hello@example.com</p>
</section>
```

### 🔹 `<footer>`
**What:** The **bottom part** of your page
**When to use:** Copyright info, social links, contact details

```html
<footer>
    <p>&copy; 2026 My Website. All rights reserved.</p>
</footer>
```

---

## 4. 🦴 Skeleton of a Simple Website

Here's the **basic structure** you need for every website:

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>

    <!-- FontAwesome CDN (for icons/logo) -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <!-- ========== HEADER ========== -->
    <header>
        <h1>
            <i class="fa-solid fa-globe"></i> My Website
        </h1>
        <nav>
            <a href="#">Home</a> |
            <a href="#">About</a> |
            <a href="#">Contact</a>
        </nav>
    </header>

    <!-- ========== MAIN CONTENT ========== -->
    <main>

        <!-- Section 1: Welcome -->
        <section>
            <h2>Welcome</h2>
            <p>This is my first website built with HTML!</p>
        </section>

        <!-- Section 2: About -->
        <section>
            <h2>About Us</h2>
            <p>We are learning full stack development with Laravel.</p>
        </section>

        <!-- Section 3: Services -->
        <section>
            <h2>Our Services</h2>
            <p>Web Development | Mobile Apps | UI/UX Design</p>
        </section>

    </main>

    <!-- ========== FOOTER ========== -->
    <footer>
        <p>&copy; 2026 My Website. Made with ❤️</p>
    </footer>

</body>
</html>
```

---

## 5. 🎨 What is FontAwesome?

### In Simple Words:
**FontAwesome = a library of ready-made icons** (like ✉️ 📱 🏠 🎨 etc.)

Instead of drawing icons yourself, you just **use a class name** and the icon appears!

### Examples:
```html
<i class="fa-solid fa-house"></i>      🏠 Home
<i class="fa-solid fa-envelope"></i>   ✉️ Email
<i class="fa-solid fa-phone"></i>      📞 Phone
<i class="fa-solid fa-globe"></i>      🌐 Globe (logo)
<i class="fa-brands fa-github"></i>    🐙 GitHub
<i class="fa-brands fa-facebook"></i>  📘 Facebook
```

### How to Use It (2 steps):

**Step 1:** Add this line in your `<head>`:
```html
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
```

**Step 2:** Use the icon anywhere in your HTML:
```html
<i class="fa-solid fa-star"></i>  <!-- ⭐ Star icon -->
```

> That's it! No downloading, no setup — just copy-paste and use.

---

## 6. 🌐 What is CDNJS (CDN)?

### What is CDN?
**CDN = Content Delivery Network**

Think of it like this:
- Instead of **downloading** a file (like FontAwesome CSS) and keeping it on your computer...
- You **borrow it from the internet** through a link

It's like watching a movie on **YouTube** (CDN) instead of downloading it to your PC.

### What is cdnjs.com?
- **cdnjs.cloudflare.com** is a **free website** where thousands of libraries are hosted
- You just go there, **search** for the library, **copy the link**, and paste it in your HTML
- Popular libraries available: FontAwesome, Bootstrap, jQuery, Animate.css, etc.

### How to Use CDNJS:

1. Go to **[cdnjs.com](https://cdnjs.com)**
2. **Search** for the library you need (e.g., "font-awesome")
3. **Copy** the `<link>` tag they give you
4. **Paste** it in your HTML `<head>`

### Why Use CDN?
| Feature              | Without CDN          | With CDN                  |
|----------------------|----------------------|---------------------------|
| Download files?      | ✅ Yes               | ❌ No                     |
| Takes storage space? | ✅ Yes               | ❌ No                     |
| Updates?             | Manual               | Automatic (latest version)|
| Works offline?       | ✅ Yes               | ❌ No (needs internet)    |
| Speed?               | Same                 | Often **faster** (cached servers worldwide) |

---

## 📝 Quick Recap

| Topic               | Key Point                                           |
|----------------------|-----------------------------------------------------|
| Block elements       | Full width, new line (div, p, h1, ul)              |
| Inline elements      | Content width, no new line (span, a, strong)       |
| HTML tree            | Tags inside tags — Parent → Child → Grandchild     |
| `<header>`           | Top of page — logo, navigation                     |
| `<main>`             | Main content — only ONE per page                   |
| `<section>`          | Group of related content inside main               |
| `<footer>`           | Bottom of page — copyright, links                  |
| FontAwesome          | Free icon library — use `<i>` with class names     |
| CDN                  | Load files from internet instead of downloading    |
| cdnjs.com            | Free website to find and copy library links        |

---

> **💡 Remember:** Every website follows this skeleton:
> `header` → `main` (with `section`s) → `footer`
>
> And you can add icons easily with FontAwesome + CDN! 🚀
