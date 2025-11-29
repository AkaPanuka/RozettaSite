
 <form action="#" method="post" form id="dodgeForm" onsubmit="processFormDodge();return false">

  
  <div class="row">  
   
    <div class="col-xl-3 col-lg-6 col-sm-12"> 
       <div class="input-group input-group-sm mb-3">
  <label class="input-group-text" for="yourDex">Your DEX</label>
  <select class="form-select" id="yourDex" name="yourDexStat">
    <option value="1">1</option>
    <option value="2">2</option>
    <option value="3">3</option>
    <option value="4">4</option>
    <option value="5">5</option>
    <option value="6">6</option>
    <option value="7">7</option>
    <option value="8">8</option>
    <option value="9">9</option>
    <option value="10">10</option>
    <option value="11">11</option>
    <option value="12">12</option>
    <option value="13">13</option>
    <option value="14">14</option>
    <option value="15">15</option>
  </select>
        </div>
    </div>
    
        <div class="col-xl-3 col-lg-6 col-sm-12"> 
       <div class="input-group input-group-sm mb-3">
  <label class="input-group-text" for="foeDex">Foe DEX</label>
  <select class="form-select" id="foeDex" name="foeDexStat">
    <option value="1">1</option>
    <option value="2">2</option>
    <option value="3">3</option>
  </select>
        </div>
    </div>
    
        <div class="col-xl-4 col-lg-6 col-sm-12"> 
       <div class="input-group input-group-sm mb-3">
  <label class="input-group-text" for="action">Action</label>
  <select class="form-select" id="action" name="actionSelectDodge">
    <option value="Main Action">Main Action</option>
    <option value="Bonus Action">Bonus Action</option>
  </select>
        </div>
    </div>   
        <div class="col-xl-2 col-lg-6 col-sm-12 mb-3"> 
             <div class="d-grid gap-2"><input type="submit" value="submit" class="btn btn-outline-secondary btn-sm"></div>
    </div>
</div>
</form>
 
   <!-- Results -->
    <div class="alert alert-secondary" role="alert">
    <b>Result:</b> <span id="dodgeResult"></span>


    </div>


<script>
  
    
        //display data
        function processFormDodge(){
            
            var yourDexDodge = (Number(dodgeForm.yourDexStat.value));
            var foeDexDodge = (Number(dodgeForm.foeDexStat.value));
            var actionSelectD = (dodgeForm.actionSelectDodge.value);
      
        //Main Action
            
         var allFoeD1M = {1:10, 2:18, 3:24, 4:26, 5:30, 6:34, 7:39, 8:45, 9:51, 10:55, 11:60, 12:67, 13:70, 14:73, 15:77 };
         var someFoeD1M = {1:30, 2:32, 3:31, 4:34, 5:35, 6:36, 7:36, 8:35, 9:33, 10:32, 11:30, 12:25, 13:23, 14:21, 15:20 };
         var littleFoeD1M = {1:60, 2:50, 3:45, 4:40, 5:35, 6:30, 7:25, 8:20, 9:16, 10:13, 11:10, 12:8, 13:7, 14:6, 15:3 };
            
         var allFoeD2M = {1:5, 2:10, 3:19, 4:23, 5:26, 6:30, 7:34, 8:39, 9:45, 10:50, 11:55, 12:63, 13:67, 14:71, 15:73 };
         var someFoeD2M = {1:25, 2:30, 3:31, 4:33, 5:34, 6:35, 7:36, 8:36, 9:35, 10:32, 11:31, 12:26, 13:24, 14:21, 15:20 };
         var littleFoeD2M = {1:70, 2:60, 3:50, 4:44, 5:40, 6:35, 7:30, 8:25, 9:20, 10:18, 11:14, 12:11, 13:9, 14:8, 15:7 };

         var allFoeD3M = {1:5, 2:9, 3:14, 4:19, 5:23, 6:28, 7:32, 8:35, 9:41, 10:46, 11:51, 12:56, 13:63, 14:65, 15:58 };
         var someFoeD3M = {1:20, 2:26, 3:28, 4:30, 5:31, 6:32, 7:34, 8:35, 9:34, 10:33, 11:31, 12:28, 13:25, 14:24, 15:23 };
         var littleFoeD3M = {1:75, 2:65, 3:58, 4:51, 5:46, 6:40, 7:34, 8:30, 9:25, 10:21, 11:18, 12:15, 13:12, 14:11, 15:9 };

            
        //Bonus Action
         var allFoeD1B = { 1:5, 2:9, 3:12, 4:13, 5:15, 6:17, 7:19, 8:22, 9:25, 10:26, 11:30, 12:33, 13:35, 14:37, 15:40 };
         var someFoeD1B = {1:15, 2:15, 3:16, 4:17, 5:17, 6:18, 7:18, 8:18, 9:17, 10:17, 11:16, 12:16, 13:15, 14:15, 15:15 };
         var littleFoeD1B = {1:80, 2:76, 3:72, 4:70, 5:68, 6:65, 7:63, 8:60, 9:58, 10:57, 11:54, 12:51, 13:50, 14:48, 15:45 };
            
         var allFoeD2B = {1:3, 2:7, 3:10, 4:12, 5:14, 6:15, 7:17, 8:20, 9:23, 10:24, 11:28, 12:32, 13:33, 14:35, 15:38 };
         var someFoeD2B = {1:12, 2:12, 3:13, 4:14, 5:15, 6:16, 7:17, 8:18, 9:17, 10:17, 11:16, 12:16, 13:16, 14:15, 15:14 };
         var littleFoeD2B = {1:85, 2:81, 3:77, 4:74, 5:71, 6:69, 7:66, 8:62, 9:60, 10:59, 11:56, 12:52, 13:51, 14:50, 15:48 };
            
         var allFoeD3B = {1:1, 2:4, 3:8, 4:10, 5:12, 6:14, 7:16, 8:19, 9:22, 10:23, 11:25, 12:29, 13:32, 14:33, 15:35 };
         var someFoeD3B = {1:9, 2:10, 3:11, 4:12, 5:13, 6:14, 7:15, 8:16, 9:16, 10:17, 11:17, 12:17, 13:16, 14:16, 15:15 };
         var littleFoeD3B = {1:90, 2:86, 3:81, 4:78, 5:75, 6:72, 7:69, 8:65, 9:62, 10:60, 11:58, 12:54, 13:52, 14:51, 15:50 };
            
        console.log(allFoeD1M);
            
            
            if(actionSelectD == "Main Action"){
                
                        switch(foeDexDodge){
                
            case 1:
                var mainAll = allFoeD1M[yourDexDodge];
                var mainSome = someFoeD1M[yourDexDodge];
                var mainLittle = littleFoeD1M[yourDexDodge];
                break;
                
            case 2:
                var mainAll = allFoeD2M[yourDexDodge];
                var mainSome = someFoeD2M[yourDexDodge];
                var mainLittle = littleFoeD2M[yourDexDodge];
                break;
                
            case 3:
                var mainAll = allFoeD3M[yourDexDodge];
                var mainSome = someFoeD3M[yourDexDodge];
                var mainLittle = littleFoeD3M[yourDexDodge];
                break;             
                }
                
                
                
            } else {
                
                        switch(foeDexDodge){
                
            case 1:
                var mainAll = allFoeD1B[yourDexDodge];
                var mainSome = someFoeD1B[yourDexDodge];
                var mainLittle = littleFoeD1B[yourDexDodge];
                break;
                
            case 2:
                var mainAll = allFoeD2B[yourDexDodge];
                var mainSome = someFoeD2B[yourDexDodge];
                var mainLittle = littleFoeD2B[yourDexDodge];
                break;
                
            case 3:
                var mainAll = allFoeD3B[yourDexDodge];
                var mainSome = someFoeD3B[yourDexDodge];
                var mainLittle = littleFoeD3B[yourDexDodge];
                break;             
                }

            }

            
            dodgeResult.innerHTML = "<br>" + mainAll + 
            "% chance to take NO damage.<br>" + mainSome + 
            "% chance to take HALF damage.<br>" + mainLittle + 
            "% Chance to take 3/4 damage."; 
            
        }

</script>