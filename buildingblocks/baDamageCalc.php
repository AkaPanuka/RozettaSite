 <form action="#" method="post" form id="baForm" onsubmit="processForm();return false">
       
       <div class="row">
           <div class="col-xl-3 col-lg-6 col-sm-12">
<div class="input-group input-group-sm mb-3">
                   <span for="STR" class="input-group-text" id="str_label">STR</span>
                    <input class="form-control" type="number" id="str" name="stat_str" aria-describedby="str_label"> 
     </div>
           </div>
           
                    <div class="col-xl-3 col-lg-6 col-sm-12">
                    <div class="input-group input-group-sm mb-3">
                   <span for="CNS" class="input-group-text" id="cns_label">CNS</span>
        <input class="form-control" type="number" id="cns" name="stat_cns" aria-describedby="cns_label">
           </div>
           </div>
           
                            <div class="col-xl-4 col-lg-6 col-sm-12">
                    <div class="input-group input-group-sm mb-3">
                   <span for="PC" class="input-group-text" id="pc_label">Post Count</span>
        <input class="form-control" type="number" id="pc" name="stat_pc" aria-describedby="pc_label">
           </div>
           </div>

     <div class="col-xl-2 col-lg-6 col-sm-12">
         <div class="d-grid gap-2"><input type="submit" value="submit" class="btn btn-outline-secondary btn-sm"></div><br>
           </div>
       </div>
    </form>
    <div class="alert alert-secondary" role="alert">
    <b>Result:</b> <span id="result"></span>
    </div>

<script>
    
            
        //display data
        function processForm(){
            
            var baseStr = (Number(baForm.stat_str.value));
            var baseDamage = ((baseStr*3)*2);
            var cnsValue = Number(baForm.stat_cns.value);
            var psValue = Number(baForm.stat_pc.value);
            
            //Calculating maximum damage


            switch(cnsValue){
                case 1:
                    maxDamage = Math.round(baseDamage * 1.2);
                    break;
                
                case 2:
                    maxDamage = Math.round(baseDamage * 1.14285);
                    break;
                    
                case 3:
                    maxDamage = Math.round(baseDamage * 1.1);
                    break;
                    
                case 4:
                    maxDamage = Math.round(baseDamage *1.0666);
                    break;
                    
                case 5:
                    maxDamage = Math.round(baseDamage *1.05);
                    break;
            }
           
            //Calculating minimum damage
            switch(cnsValue){
                case 1:
                    minDamage = Math.round(baseDamage * 0.8);
                    break;
                
                case 2:
                    minDamage = Math.round(baseDamage * 0.85714);
                    break;
                    
                case 3:
                    minDamage = Math.round(baseDamage * 0.9);
                    break;
                    
                case 4:
                    minDamage = Math.round(baseDamage *0.9333333);
                    break;
                    
                case 5:
                    minDamage = Math.round(baseDamage *0.95);
                    break;
            }

            
            if (cnsValue > 5){
                result.innerHTML = "Consistency stat cannot be higher than 5."
            } else if (baseStr > 15){
                result.innerHTML = "Strength stat cannot be higher than 15."
            } else {
                
                
                if (psValue < 1){
                    result.innerHTML = "Post count must be at least 1."
                } else {
                    
              result.innerHTML = Math.round(minDamage/psValue) + " - " + Math.round(maxDamage/psValue) + " damage."
                  }
        }
}

</script>