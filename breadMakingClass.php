<?php
  $pageContent = "contentPages/contentBreadMakingClass.php";
  include("templates/template.php");
?>
<script type="text/javascript">
  setPageTitle("Bread Making Class");
  const thisSection = document.querySelector(".breadMakingClassPromo");

  let  imageContainer  = createContainerImage("images/breadMakingClass_1.jpg")
      ,textContainer = createContainerText({
                     h3:"Bread Making Class"
                    ,ul: [
  "Hands-on sourdough bread making class – $350 + GST",
  "Held on the first Saturday of every month",
  "9:00 AM to 5:00 PM, with lunch provided"
]

                    ,input:{type:"submit"
                           ,class:"btn btn-primary col-3 my-2"
                           ,role:"button"
                           ,value:"JOIN NOW!"
                           ,name:"JOIN_CLASS"}
                   });
  container = createContainerWithTwoColumns(imageContainer, textContainer);
  thisSection.appendChild(container);//about us class container
</script>
