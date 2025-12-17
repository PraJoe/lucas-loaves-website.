<?php
  $pageContent = "contentPages/contentAboutUs.php";
  include("templates/template.php");
?>
<script type="text/javascript">
  setPageTitle("About Us");
  const thisMainSection = document.querySelector("main");

  //About Luca's Loaves
  let imageContainer  = createContainerImage("images/aboutUs/breadByHand_1.jpg")
      ,textContainer = createContainerText({
                     h3:"Welcome to our bakery shop"
                    ,p:"We make real bread from the best organic ingredients – by hand, with dedication and with the best of care. Our sourdough is hand-kneaded, naturally fermented, and easier to digest than store-bought bread."
                   })
      ,container = createContainerWithTwoColumns(imageContainer,textContainer);
  thisMainSection.appendChild(container);

  //Why Choose Luca's Loaves?
  imageContainer  = createContainerImage("images/aboutUs/aboutLuca_2.jpg");
  textContainer = createContainerText({
                   h3:"Why us?"
                  ,ul:["No commercial/store-bought yeast",
          "Hand kneaded and shaped in-house",
          "Prepared over 14–17 hours",
          "Organic flour and filtered water; solar-powered oven",
          "Fresh, wholesome, and easy to digest"]
                 });
  container = createContainerWithTwoColumns(textContainer, imageContainer);
  thisMainSection.appendChild(container);

  //About Luca
  imageContainer  = createContainerImage("images/aboutUs/lifeguard_1.jpg");
  textContainer = createContainerText({
                     h3:"Know Lucas better"
                    ,p:"After began his career as a lifeguard, but after losing his job, he discovered a passion for baking, through experimentation and dedication, he quickly built a successful bakery shop."
                  });
  container = createContainerWithTwoColumns(imageContainer,textContainer);
  thisMainSection.appendChild(container);
</script>
