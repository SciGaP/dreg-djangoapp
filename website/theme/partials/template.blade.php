<link media="all" type="text/css" rel="stylesheet" href="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/css/zoom.css"/>

<div class="col-md-offset-2 col-md-9 breathing-space scigap-info" >
	<p class="text-center" style="color:#cccccc;">
        Find the location of transcriptional regulatory elements and transcription factoring binding using genomic data.
        </p>
        <p class="text-center" style="color:#444444;">
        The gateway status and updates are <A target=_blank href="https://github.com/Danko-Lab/dREG/blob/master/gateway-update.md"><B>here!</b></A>
        </p>

<div style="border: 1px solid #f5c6cb; background-color: #E6F4EA; color: #1E7F3E; padding: 15px; border-radius: 6px; margin: 15px auto; max-width: 88%; display: flex; align-items: center; justify-content: center;">
  <div style="text-align: center; font-size: 16px;">
        <img src="/themes/dreg/assets/img/congratulation.png" alt="Warning" style="height:30px; margin-right:15px; flex-shrink: 0;" />

The dREG gateway has recently been restructured.
If you encounter any issues, please contact the administrator at dreg.gateway@gmail.com.
Thank you for your patience.


  </div>
</div>


	
<hr/>

<div class="col-md-offset-1 col-md-5" style="margin-left: 5%" >
    <H2> dREG Service</H2>
    <p style="font-size:14px; margin-top:10px; text-align:justify">
    The dREG model in the gateway predicts the location of enhancers and promoters using PRO-seq, GRO-seq, or ChRO-seq data.  The server takes as input bigWig files provided by the user, which represent PRO-seq signal on the plus and minus strand.  The gateway uses a pre-trained dREG model to identify divergent transcript start sites and impute the predicted DNase-I hypersensitivity signal across the genome. The current dREG model works in any mammalian organism.</p>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
Registered users need only upload experimental data in the required format and push the start button. Once the job is finished, the user will be notified by e-mail. Results can be downloaded to the user’s local machine, or viewed in the Genome Browser via the handy trackhub link. </p>

    <p style="font-size:14px; margin-top:5px;text-align:justify">
    <img src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/webdev-bullet-icon.png" style="height:20px"></img>
    Use the Danko lab's <b>mapping pipeline</b> (<A target=_blank href="https://github.com/Danko-Lab/proseq2.0">here</A>) to prepare bigWig files from fastq files or <b>convert BAM files</b> of mapped reads to bigWig (<A target=_blank href="https://github.com/Danko-Lab/RunOnBamToBigWig">here</A>).
    </p>

    <p style="font-size:14px; margin-top:5px;text-align:justify">
    <img src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/webdev-bullet-icon.png" style="height:20px"></img>
    See our <A href="{{ URL::to('/') }}/pages/doc">documentation</A>, <A href="{{ URL::to('/') }}/pages/doc#faq">FAQ</a>, 
     <A target=_blank href="https://github.com/Danko-Lab/dREG">GitHub</A>,
     <A target=_blank href="https://genome.cshlp.org/content/29/2/293.short">dREG paper</A>, or
     <A target=_blank href="https://currentprotocols.onlinelibrary.wiley.com/doi/abs/10.1002/cpbi.70">dREG protocol</A> for additional questions.</p>

   <img id="myImg2" alt="dREG model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dREG.model.png" style="width:100%"></img>
   <p class="text-center"><small>Click the figure to enlarge it</small></p>
   <div id="myModal2" class="modal" onkeypress="document.getElementById('myModal2').style.display='none'" >
     <span class="close" onclick="document.getElementById('myModal2').style.display='none'">&times;</span>
     <img class="modal-content" id="img02">
     <div id="caption"></div>
   </div>
</div>



<div class="col-md-offset-1 col-md-5" style="margin-left: 5%">
    <H2> dTOX Service </H2>
    <p style="font-size:14px; margin-top:10px;text-align:justify"> 
The dTOX models in the gateway predict the binding status of transcription factor binding sites using PRO-seq, ATAC-seq, or DNase-I-seq data. The server takes as input bigWig files provided by the user, which represent the PRO-seq, ATAC-seq, or DNase-1-seq signal on the plus and minus strand. The gateway uses two pre-trained dTOX models to identify transcription factor binding patterns genome-wide. The current dTOX models work in any mammalian organism and on any motif that has an associated position-weight matrix. To run the dTOX models on genomes other than hg19 and mm10, download the R package (<A target=_blank href="https://github.com/Danko-Lab/dTOX">here</A>). </p>    
    <p style="font-size:14px; margin-top:10px;text-align:justify">
The web operations are same as the dREG model. Users need to login -> upload data -> run data. Results can be downloaded or viewed in the WashU Genome browser.</p>
    <p style="font-size:14px; margin-top:5px;text-align:justify">
    <img src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/webdev-bullet-icon.png" style="height:20px"></img>
    Use the Danko lab's pipeline to <b>convert BAM files</b> of mapped reads to bigWig (<A ta
rget=_blank href="https://github.com/Danko-Lab/RunOnBamToBigWig">here for PRO-seq</A>), (<A ta
rget=_blank href="https://github.com/Danko-Lab/utils/dnase/BamToBigWig">here for DNase-I-seq</A>), and (<A ta
rget=_blank href="https://github.com/Danko-Lab/utils/atacseq/BamToBigWig">here for ATAC-seq</A>).
    </p>

    <p style="font-size:14px; margin-top:5px;text-align:justify">
   <img src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/webdev-bullet-icon.png" style="height:20px"></img>
   See our <A href="{{ URL::to('/') }}/pages/dtox-doc">documentation</A>, <A href="{{ URL::to('/') }}/pages/dtox-doc#faq">FAQ</a> for additional questions. Currently the paper is in preparation.
   </p>
   
   <img id="myImg3" alt="dTOX model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dTOX.model.png" style="width:100%"></img>
   <p class="text-center"><small>Click the figure to enlarge it</small></p>
   <div id="myModal3" class="modal" onkeypress="document.getElementById('myModal3').style.display='none'" >
   <span class="close" onclick="document.getElementById('myModal3').style.display='none'">&times;</span>
   <img class="modal-content" id="img03">
     <div id="caption"></div>
   </div>
</div>


<hr style="width:100%"/>


<div class="col-md-offset-1 col-md-5" style="margin-left: 5%" >
    <H2> tfTarget Service</H2>
    <p style="font-size:14px; margin-top:10px; text-align:justify">

Transcription factors (TFs) regulate complex programs of gene transcription by binding to short DNA sequence motifs within transcription regulatory elements (TRE). tfTarge is a unified framework that identifies the "TF -> TRE -> target gene" networks that are differential regulated between two conditions, e.g. experimental vs. control, using PRO-seq/GRO-seq/ChRO-seq data as the input. The online service provies a convenient method for users without assuming knowledge with R environment, users can directly run the bigWig data on the dREG gateway.</p>

    <p style="font-size:14px; margin-top:10px;text-align:justify">
Registered users need only upload experimental data in the required format and push the start button. Once the job is finished, the user will be notified by e-mail. Results can be downloaded to the user's local machine. </p>

    <p style="font-size:14px; margin-top:5px;text-align:justify">
    <img src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/webdev-bullet-icon.png" style="height:20px"></img>
    Use the Danko lab's <b>mapping pipeline</b> (<A target=_blank href="https://github.com/Danko-Lab/proseq2.0">here</A>) to prepare bigWig files from fastq files or <b>convert BAM files</b> of mapped reads to bigWig (<A target=_blank href="https://github.com/Danko-Lab/RunOnBamToBigWig">here</A>).
    </p>

    <p style="font-size:14px; margin-top:5px;text-align:justify">
    <img src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/webdev-bullet-icon.png" style="height:20px"></img>
    See our <A href="{{ URL::to('/') }}/pages/tftarget-doc">documentation</A>, <A href="{{ URL::to('/') }}/pages/tftarget-doc#faq">FAQ</a>,
     <A target=_blank href="https://github.com/Danko-Lab/tfTarget">GitHub</A>,
     <A target=_blank href="https://www.nature.com/articles/s41588-018-0244-3">NG's paper</A>, or
     <A target=_blank href="https://currentprotocols.onlinelibrary.wiley.com/doi/abs/10.1002/cpbi.70">dREG protocol</A> for additional questions.</p>

   <img id="myImg4" alt="tftarget model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/tftarget.model.png" style="width:100%"></img>
   <p class="text-center"><small>Click the figure to enlarge it</small></p>
   <div id="myModal4" class="modal" onkeypress="document.getElementById('myModal4').style.display='none'" >
     <span class="close" onclick="document.getElementById('myModal4').style.display='none'">&times;</span>
     <img class="modal-content" id="img04">
     <div id="caption"></div>
   </div>
</div>


<div class="col-md-offset-1 col-md-5" style="margin-left: 5%">
    <H2> BayesPrism Service </H2>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
BayesPrism is a fully Bayesian inference of tumor microenvironment composition and gene expression. It consists of the deconvolution module and the embedding learning module. The deconvolution module leverages cell-type-specific expression profiles from scRNA-seq and implements a fully Bayesian inference to jointly estimate the posterior distribution of cell-type composition and cell type-specific gene expression from bulk RNA-seq expression of tumor samples. The embedding learning module uses Expectation-maximization (EM) to approximate the tumor expression using a linear combination of tumor pathways while conditional on the inferred expression and fraction of non-tumor cells estimated by the deconvolution module. Only the deconvolution module has been implemented as an online service due to the limitation of running time on the dREG gateway.</p>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
The web operations are the same as the dREG model. Users need to login -> upload data -> run data. Results can be downloaded and further analyzed in R or Python.</p>
   

    <p style="font-size:14px; margin-top:5px;text-align:justify">
    <img src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/webdev-bullet-icon.png" style="height:20px"></img>
   See our <A href="{{ URL::to('/') }}/pages/ted-doc">documentation</A>, 
    <A href="{{ URL::to('/') }}/pages/ted-doc#faq">FAQ</a>,
    <A target=_blank href="https://github.com/ganko-Lab/TED">GitHub</A>, or
    <A target=_blank href="https://www.biorxiv.org/content/10.1101/2020.01.07.897900v3">paper</A>
 for additional questions.
   </p>
   
   <img id="myImg5" alt="BayesPrism model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/bayesprism.model.png" style="width:100%"></img>
   <p class="text-center"><small>Click the figure to enlarge it</small></p>
   <div id="myModal5" class="modal" onkeypress="document.getElementById('myModal5').style.display='none'" >
   <span class="close" onclick="document.getElementById('myModal5').style.display='none'">&times;</span>
   <img class="modal-content" id="img05">
     <div id="caption"></div>
   </div>
</div>


<hr style="width:100%"/>

<div class="col-md-offset-1 col-md-5" style="margin-left: 5%">
    <H2> BioSeq2Seq Service </H2>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
    BioSeq2Seq is a deep learning framework designed to predict transcriptional regulatory signals. It simultaneously processes raw transcript data (RO-seq) and DNA sequences to generate various transcription-related outputs, including histone modification levels, locations of functional elements, gene expression levels, and transcription factor binding sites. The online service offers a user-friendly solution that allows users to run bigWig data directly through the BioSeq2Seq gateway without requiring any knowledge of CUDA or Python environments.
    </p>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
    The web operations are the same as the dREG model. Users need to login -> upload data -> run data. Results can be downloaded and further analyzed in Python.
   </p>
    <p style="font-size:14px; margin-top:5px;text-align:justify">
    <img src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/webdev-bullet-icon.png" style="height:20px"></img>
   See our <A href="{{ URL::to('/') }}/pages/BioSeq2Seq-doc">documentation</A>, 
    <A href="{{ URL::to('/') }}/pages/BioSeq2Seq-doc#faq">FAQ</a>
    for additional questions.
   </p>
   
   <div class="hidden-xs hidden-sm" style="height:40px;" aria-hidden="true"></div>

   <img id="myImg6" alt="BioSeq2Seq model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/BioSeq2Seq.model.png" style="width:100%"></img>
   <p class="text-center"><small>Click the figure to enlarge it</small></p>
   <div id="myModal6" class="modal" onkeypress="document.getElementById('myModal6').style.display='none'" >
   <span class="close" onclick="document.getElementById('myModal6').style.display='none'">&times;</span>
   <img class="modal-content" id="img06">
     <div id="caption"></div>
   </div>
</div>

<div class="col-md-offset-1 col-md-5" style="margin-left: 5%">
    <H2> PPA Service </H2>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
PPA (Partition, Predict and Assemble) is a novel and flexible framework for non-coding RNA secondary structure prediction. It first partitions the RNA sequence into independent fragments at exterior loop-bases, then independently predicts the secondary structure of each fragment, and finally assembles them to construct the complete RNA secondary structure. We provide a custom-designed deep learning model ELPBert for RNA partition and several prevalent methods for Prediction, including energy-based methods RNAfold, mfold and Linearfold, statistical learning-based methods ContraFold and EternaFold, deep-learning methods SPOT-RNA, MXfold2, Ufold, RNADiffFold, and iFold. 
    </p>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
The online service offers a user-friendly method for running PPA without requiring knowledge of CUDA and python environments. Users can directly upload RNA sequence to the PPA gateway for secondary structure prediction. Users can also upload user-defined models for partition and prediction.
   </p>
   
   <img id="myImg8" alt="PPA model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/PPA.model.png" style="width:60%; display: block; margin: 0 auto;"></img>
   <p class="text-center"><small>Click the figure to enlarge it</small></p>
   <div id="myModal8" class="modal" onkeypress="document.getElementById('myModal8').style.display='none'" >
   <span class="close" onclick="document.getElementById('myModal8').style.display='none'">&times;</span>
   <img class="modal-content" id="img08">
     <div id="caption"></div>
   </div>
</div>

<hr style="width:100%"/>

<div class="col-md-offset-1 col-md-5" style="margin-left: 5%">
    <H2> dHIT2 Service </H2>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
dHIT2 is a deep learning method for predicting histone modification marks. It can simultaneously transform primary transcripts (RO-seq) and DNA sequences into ChIP-seq profiles representing ten different histone modifications. The online service provies a convenient method for users without assuming knowledge with CUDA and python environment, users can directly run the bigWig data on the dHIT2 gateway.
    </p>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
The web operations are the same as the dREG model. Users need to login -> upload data -> run data. Results can be downloaded and further analyzed in Python.
   </p>
    <p style="font-size:14px; margin-top:5px;text-align:justify">
    <img src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/webdev-bullet-icon.png" style="height:20px"></img>
   See our <A href="{{ URL::to('/') }}/pages/dhit2-doc">documentation</A>, 
    <A href="{{ URL::to('/') }}/pages/dhit2-doc#faq">FAQ</a>
    for additional questions.
   </p>
   
   <img id="myImg9" alt="dHIT2 model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dhit2.model.png" style="width:100%"></img>
   <p class="text-center"><small>Click the figure to enlarge it</small></p>
   <div id="myModal9" class="modal" onkeypress="document.getElementById('myModal9').style.display='none'" >
   <span class="close" onclick="document.getElementById('myModal9').style.display='none'">&times;</span>
   <img class="modal-content" id="img09">
     <div id="caption09"></div>
   </div>
</div>

<div class="col-md-offset-1 col-md-5" style="margin-left: 5%">
    <H2> dHICA Service </H2>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
dHICA is a deep learning model that integrates DNA sequence data and chromatin accessibility to predict multiple levels of histone modifications (H3K122ac, H3K4me1, H3K4me2, H3K4me3, H3K27ac, H3K27me3, H3K36me3, H3K9ac, H3K9me3, and H4K20me1) simultaneously. There are two options for chromatin accessibility data: ATAC-seq (fold change over control) or DNase-seq (read-depth normalized signal).
    </p>
    <p style="font-size:14px; margin-top:10px;text-align:justify">
The online service offers a user-friendly method for running dHICA without requiring knowledge of CUDA and python environments. Users can directly upload their chromatin accessibility data to the dHICA gateway for analysis.
    </p>
    <p style="font-size:14px; margin-top:5px;text-align:justify">
    <img src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/webdev-bullet-icon.png" style="height:20px"></img>
    See our <A href="{{ URL::to('/') }}/pages/dHICA-doc">documentation</A>, 
    <A href="{{ URL::to('/') }}/pages/dHICA-doc#faq">FAQ</a>
    for additional questions.
   </p> 
   
   <img id="myImg7" alt="dHICA model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dhica.model.png" style="width:100%"></img>
   <p class="text-center"><small>Click the figure to enlarge it</small></p>
   <div id="myModal7" class="modal" onkeypress="document.getElementById('myModal7').style.display='none'" >
   <span class="close" onclick="document.getElementById('myModal7').style.display='none'">&times;</span>
   <img class="modal-content" id="img07">
     <div id="caption"></div>
   </div>
</div>

<script>
// Get the modal
var modal = document.getElementById('myModal');
// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById('myImg');
var modalImg = document.getElementById("img01");
var captionText = document.getElementById("caption");
img.onclick = function(){
    modal.style.display = "block";
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
}
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
</script>


<script>
// Get the modal
var modal = document.getElementById('myModal2');
// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById('myImg2');
var modalImg = document.getElementById("img02");
var captionText = document.getElementById("caption");
img.onclick = function(){
    modal.style.display = "block";
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
}
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
</script>

<script>
// Get the modal
var modal = document.getElementById('myModal3');
// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById('myImg3');
var modalImg = document.getElementById("img03");
var captionText = document.getElementById("caption");
img.onclick = function(){
    modal.style.display = "block";
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
}
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
</script>

<script>
// Get the modal
var modal = document.getElementById('myModal4');
// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById('myImg4');
var modalImg = document.getElementById("img04");
var captionText = document.getElementById("caption");
img.onclick = function(){
    modal.style.display = "block";
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
}
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
</script>

<script>
// Get the modal
var modal = document.getElementById('myModal5');
// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById('myImg5');
var modalImg = document.getElementById("img05");
var captionText = document.getElementById("caption");
img.onclick = function(){
    modal.style.display = "block";
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
}
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
</script>

<script>
// Get the modal
var modal = document.getElementById('myModal6');
// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById('myImg6');
var modalImg = document.getElementById("img06");
var captionText = document.getElementById("caption");
img.onclick = function(){
    modal.style.display = "block";
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
}
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
</script>

<script>
// Get the modal
var modal = document.getElementById('myModal7');
// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById('myImg7');
var modalImg = document.getElementById("img07");
var captionText = document.getElementById("caption");
img.onclick = function(){
    modal.style.display = "block";
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
}
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
</script>

<script>
// Get the modal
var modal = document.getElementById('myModal8');
// Get the image and insert it inside the modal - use its "alt" text as a caption
var img = document.getElementById('myImg8');
var modalImg = document.getElementById("img08");
var captionText = document.getElementById("caption");
img.onclick = function(){
    modal.style.display = "block";
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
}
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
</script>

<br style="clear:both"/>
<hr style="color:green"/>

<h1 class="text-center">Gateway Introduction</h1>

<div style="width: 92%; margin-left: 5%; padding-left:15px">
<p>
The dREG gateway is a cloud platform developed by the <A target=_blank href="http://www.dankolab.org/">Danko lab</a> at the <A target=_blank href="https://www2.vet.cornell.edu/departments-centers-and-institutes/baker-institute">Baker Institute</A>, <A target=_blank href="http://www.cornell.edu">Cornell University</A> and supported by the <A target=_blank href="https://www.scigap.org/">SciGap</A> (Science Gateway Platform as a Service) and <A target=_blank href="https://www.xsede.org/">XSEDE</A> (Extreme Science and Engineering Discovery Environment).</p> 
Currently, this gateway hosts four bioinformatics services for functional analysis of sequencing data, dREG peak calling, dTOX, tfTarget, and BayesPrism on XSEDE computing nodes. The architecture and details are <A href="{{ URL::to('/') }}/pages/about">here</a>.
</div>

<hr style="color:green"/>

<h1 class="text-center">Publications</h1>
<div style="width: 92%; margin-left: 5%; padding-left:15px">
<table>

<tr>
<td width="50px"><img id="myImg2" alt="dREG model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/n1.jpg" style="width:100%"></img></td>
<td>
<p  class="text-left" style="margin-left: 5px; margin-top:10px;">
Wang, N., Wang, Z., Danko, C. G., & Chu, T. (2022). <A target=_blank href="https://link.springer.com/protocol/10.1007/978-1-0716-2847-8_15">Mapping Transcription Regulation with Run-on and Sequencing Data Using the Web-Based tfTarget Gateway.</A> In DNA-Protein Interactions: Methods and Protocols (pp. 215-226). New York, NY: Springer US.
</p>
</td>
</tr>

<tr>
<td width="50px"><img id="myImg2" alt="dREG model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/n2.jpg" style="width:100%"></img></td>
<td>
<p  class="text-left" style="margin-left: 5px; margin-top:10px;">
Chu, T., Wang, Z., Peer, D., & Danko, C. G. (2022). <A target=_blank href="https://www.nature.com/articles/s43018-022-00356-3"> Cell type and gene expression deconvolution with BayesPrism enables Bayesian integrative analysis across bulk and single-cell RNA sequencing in oncology.</A> Nature Cancer, 3, 505-517.
</p>
</td>
</tr>


<tr>
<td width="50px"><img id="myImg2" alt="dREG model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/n3.jpg" style="width:100%"></img></td>
<td>
<p  class="text-left" style="margin-left: 5px; margin-top:10px;">
Wang, Z., Chu, T., Choate, L. A., & Danko, C. G. (2019). <A target=_blank href="https://genome.cshlp.org/content/29/2/293.short">Identification of regulatory elements from nascent transcription using dREG.</A> Genome Research, 29(2), 293-303.
</p>
</td>
</tr>

<tr>
<td width="50px"><img id="myImg2" alt="tfTarget model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/n4.jpg" style="width:100%"></img></td>
<td>
<p  class="text-left" style="margin-left: 5px; margin-top:10px;">
Chu, T., Edward, J. R., Gregory, T. B., ... & Danko, C. G.(2018). <A target=_blank href="https://www.nature.com/articles/s41588-018-0244-3">Chromatin run-on and sequencing maps the transcriptional regulatory landscape of glioblastoma multiforme.</A> Nature Genetics, 50, 1553-1564.</p>
</td>
</tr>


<tr>
<td width="50px"><img id="myImg2" alt="dREG model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/n5.jpg" style="width:100%"></img></td>
<td>
<p  class="text-left" style="margin-left: 5px; margin-top:10px;">
Danko, C. G., Hyland, S. L., Core, L. J., Martins, A. L., Waters, C. T., Lee, H. W., ... & Siepel, A. (2015). <A target=_blank href="http://www.nature.com/nmeth/journal/v12/n5/full/nmeth.3329.html">Identification of active transcriptional regulatory elements from GRO-seq data.</A> Nature Methods, 12(5), 433-438.</p>
</td>
</tr>

<tr>
<td width="50px"><img id="myImg2" alt="dREG model" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/n6.jpg" style="width:100%"></img></td>
<td>
<p  class="text-left" style="margin-left: 5px; margin-top:10px;">
Wang, Z., Chivu, A. G., Choate, L.A., ... & Danko, C. G. (2015). <A target=_blank href="https://www.nature.com/articles/s41588-022-01026-x">Prediction of histone post-translational modification patterns based on nascent transcription data.</A> Nature Genetics, 54, 295-305.</p>
</td>
</tr>

</table>
</div>

<br style="clear:both"/>
<hr style="color:green"/>

</div>

<div class="col-md-12 text-center" style=" padding: 20px 0 20px 0; background-color:#FFFFFF">
	<a href="http://airavata.apache.org/" target="_blank">
		<img width="200px" src="{{URL::to('/')}}/themes/{{Session::get('theme')}}/assets/img/poweredby-airavata-logo.png">
	</a>
	<a href="http://www.nsf.gov/" target="_blank" class="logo-seperation">
		<img width="200px" src="{{URL::to('/')}}/themes/{{Session::get('theme')}}/assets/img/nsf-logo.png">
	</a>
	<a href="https://www.xsede.org/" target="_blank" class="logo-seperation">
		<img width="200px" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/powered-by-xsede.gif">
	</a>
</div>


<script>
(function () {
  var modal = document.getElementById('myModal9');
  var img = document.getElementById('myImg9');
  var modalImg = document.getElementById('img09');
  var captionText = document.getElementById('caption09');
  img.onclick = function () {
    modal.style.display = 'block';
    modalImg.src = this.src;
    captionText.innerHTML = this.alt;
  };
  modal.getElementsByClassName('close')[0].onclick = function () {
    modal.style.display = 'none';
  };
}());
</script>
