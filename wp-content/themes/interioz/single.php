<?php

	get_header(); ?>
<body>
      <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
    }

    .blog-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 10px;
      font-size: 1rem;
    }

    .blog-meta .author {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .blog-meta .author img {
      width: 30px;
      height: 30px;
      border-radius: 50%;
    }

    .blog-meta .date {
      font-size: 0.9rem;
      color: #777;
    }

    .blog-content img {
      width: 100%;
      height: auto;
      border-radius: 10px;
    }

    .image-placeholder img {
      width: 100%;
      border-radius: 10px;
    }

    h1 {
      font-size: 1.8rem;
      font-weight: 600;
      margin-top: 20px;
      color: #333;
    }

    p {
      font-size: 1rem;
      color: #555;
      line-height: 1.6;
    }

    .author p {
      margin: 0;
    }
		  @media(min-width:992px){
			  .image-placeholder.scrolled{
				   position: fixed;
    width: auto;
    top: 80px;
			  }
		  }
  </style>
  <section class="py-5 najam-blog">
    <div class="container">
      <div class="row g-4">
        <!-- Main Content -->
        <div class="col-md-8">
          <div class="blog-content">
                 <?php the_post_thumbnail(); ?>
                <div class="pt-4">
                <?php the_title( '<h1>', '</h1>' ); ?>
              <div class="blog-meta">
                <div class="author">
                  <img src="<?php echo home_url(); ?>/wp-content/uploads/2025/01/default_user.jpg" alt="Author">
                  <p>admin</p>
                </div>
                <div class="date"> <?php echo get_the_date( 'jS F, Y' ); ?></div>
              </div>
              <?php the_content(); ?>
            </div>
          </div>
        </div>

        <!-- Image Placeholder -->
        <div class="col-md-4">
          <div class="image-placeholder">
            <img src="<?php echo home_url(); ?>/wp-content/uploads/2025/01/mos-marvel.webp" alt="Placeholder Image">
          </div>
        </div>
      </div>
    </div>
  </section>
	
	 <script>
        document.addEventListener("scroll", () => {
            const imagePlaceholder = document.querySelector(".image-placeholder");
            const minWidth = 992;

            if (window.innerWidth >= minWidth) {
                if (window.scrollY > 50) {
                    imagePlaceholder.classList.add("scrolled");
                } else {
                    imagePlaceholder.classList.remove("scrolled");
                }
            } else {
                imagePlaceholder.classList.remove("scrolled");
            }
        }); 
        window.addEventListener("resize", () => {
            if (window.innerWidth < 992) {
                document.querySelector(".image-placeholder").classList.remove("scrolled");
            }
        });
    </script>
	
	
	
 <?php

	get_footer();?>