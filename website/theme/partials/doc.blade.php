<div class="container">
  <div class="content">
    <div class="text-center">
      <h2 class="title top-space">dREG Documentation</h2>            
    </div>

    <ul class="nav nav-tabs nav-justified" role="tablist">
      <li role="presentation" class="active"><a href="#instructure" role="tab" data-toggle="tab">Instructions</a></li>
      <li role="presentation"><a href="#input" role="tab" data-toggle="tab">Input</a></li>
      <li role="presentation"><a href="#output" role="tab" data-toggle="tab">Output</a></li>
      <li role="presentation"><a href="#faq" role="tab" data-toggle="tab">FAQ</a></li>
</ul>

    <div class="tab-content">
      <div role="tabpanel" class="tab-pane active" id="instructure">
      <div class="row">
        <div class="col-sm-offset-1 col-sm-10 col-xs-12">
          <p class="description" style="padding:16px">
         1 &nbsp;&nbsp;<b>Login</b><br>
The user needs to log in by clicking 'Log in' link at the top-right corner of the page. Having an account provides a number of benefits, and is free and easy.
          </p>
<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="dREG login" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dreg.login.png" ></img></div>
<div style="clear:both;text-align:center;"><center>Figure 1: Login page</center></div>

      <p class="description" style="padding:16px">
         2 &nbsp;&nbsp;<b>Create a new experiment</b><br>
Select the dREG application on the Dashboard panel to create a data analysis for your data, as the following screenshot (Figure 2).
</p>
<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="dREG panel" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dREG.panel.png" ></img></div>
<div style="clear:both;text-align:center;"><center>Figure 2: dREG dashboard</center></div>


          <p class="description" style="padding:16px">
         3 &nbsp;&nbsp;<b>Set experiment name</b><br>
Set "Experiment Name", and click "Add a description" to comment on the experimental setup page (optional). Choose the project that the experiment belongs to. By default, the "Default Project" is created and used.
          </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Experiment name" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/tftarget.expname.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 3: Start new dREG experiment</center></div>

          <p class="description" style="padding:16px">
         4 &nbsp;&nbsp;<b>Upload bigWig files</b><br>
There are two ways users may use to upload bigWigs.<BR>
(1) Click "Select files from storage" to choose existing files submitted for previous tasks, or <BR>
(2) click "Drop files here or browse" to upload new files from user's storage. Note that the bigWig files of run-on sequencing are strand-specific, and hence the ordering of bigWig files needs to be matched for plus and minus strands within each condition. Additionally, as dREG uses DESeq2 to model differential transcription and perform hypothesis testing, at least two replicates are required for each condition. </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Upload bigWigs" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dREG.bigwig.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 4: Upload bigWig files</center></div>


          <p class="description" style="padding:16px">
         5 &nbsp;&nbsp;<b>Set computing parameters</b><br>
(1) Specify the prefix of the output files. This can help distinguish results from multiple experiments. 
         </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="tfTarget parameters" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dREG.param.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 5: Set computing parameters</center></div>



          <p class="description" style="padding:16px">
         6 &nbsp;&nbsp;<b>Submit the job</b><br>
Once steps 1-5 are finished, proceed to "Save and launch". Input data and parameters will be submitted to the computing node of the XSEDE cluster via the dREG gateway server. Click the checkbox next to "Receive email notification of experiment status" if needed. dREG peak calling will be automatically performed on bigWigs merged for each condition. Upon launching, users will be directed to the "Experiments" page, shown in Fig. 4. A typical experiment usually finishes within 4 hrs. Users may view the progress by logging in and clicking the "Experiment" button on the left control panel at the dashboard.
</p>

          <p class="description" style="padding:16px">
         7 &nbsp;&nbsp;<b>Check the status</b><br>
Users may view the progress by logging in and clicking the "Experiments" button on the left control panel at the dashboard. All experiments submitted are listed on this page.
          </p>
<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Experiment browse" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dREG.list.png"></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 6: Check the experiment status</center></div>

          <p class="description" style="padding:16px">
         8 &nbsp;&nbsp;<b>Check the results</b><br>
Once a job is completed, the user can click selected dREG experiment and the website will jump to Experiment Summary page. All parameters used to set up the experiment are listed on this page. The user can also access output files of dREG stored in the <B>ARCHIVE</B>. Just click the <B>ARCHIVE</B> to check any single result file. A compressed file, including input bigWigs file set, two task log files and all result files, is also provided for users. Click <B>Download Zip</B> button to download a compressed file. The downloaded file with the 'tar.gz' extension can be decompressed by the 'tar' command, the file with the 'gz' extension can be decompressed by the 'gunzip' command in Linux. 
</BR>
In <font color="RED">Safari</font>, it could be problematic because Safari tries to unzip the compressed results automatically using a non-compatible compress method. Please check <A href="https://octet.oberlin.edu/does-your-mac-unzip-zip-files-automatically/"> this link </A> to disable this feature.</p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Experiment summary" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dREG.archive.png"></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 7: dREG Archive</center></div>


         <p class="description" style="padding:16px">
        

        </div>
      </div>

    </div>


<!---- INPUT PANEL -->

      <div role="tabpanel" class="tab-pane" id="input">
      <div class="row">
        <div class="col-sm-offset-1 col-sm-10 col-xs-12">

<p class="description" align="justify">The input to dREG consists of two bigWig files which represent the position of RNA polymerase on the positive and negative strands. The sequence alignment and processing steps to make the input bigWig files are a major factor influencing how accurately dREG predicts TIRs. dREG makes several assumptions about data processing that are critical for success. </p>

<p class="description" align="justify">Critical elements of a bioinformatics pipeline that is compatible with dREG will include:</p>
<ul> 
<li class="description" style="align:justify"><b>Representing RNA polymerase location using a single base.</b><br/>
<p class="description" align="justify">PRO-seq measures the location of the RNA polymerase active site, in many cases at nearly single nucleotide resolution. Therefore, it is logical to represent the coordinate of RNA polymerase using the genomic position that best represents the polymerase location, rather than representing the entire read. dREG assumes that each read is represented in the bigWig file by a single base. We have noted poor performance when reads are extended. It is critical that users pass in bigWig files that represent RNA polymerase using a single nucleotide.</p>
</li>

<li class="description"><b>Include a copy of the Pol I transcription unit in the reference genome. </b><br/>
<p class="description" align="justify">PRO-seq data resolves the location of all four RNA polymerases found in Metazoan cells (Pol I, II, III, and Mt). DNA encoding the Pol I transcription unit is highly repetitive, and is not included in most mammalian reference genomes. Nevertheless, the Pol I transcription unit is a substantial source of reads in a typical PRO-seq experiment (10-30%). Many of these reads will align spuriously to retrotransposed and non-functional copies of the Pol I transcription unit, which can create mapping artifacts. To solve this issue, we include a single copy of the repeating DNA that encodes the Pol I transcription unit in the reference genome used to map reads. We use <A target=_blank href="https://www.ncbi.nlm.nih.gov/nuccore/U13369.1?report=fasta"><span style="background-color: #FFFF00">GenBank ID# U13369.1</span></A>. Including a copy of this transcription unit provides an alternative place for Pol I reads to map, preventing reads from accumulating in Pol I repeats.</p>
</li>

<li class="description"><b>Trim 3' adapters, but leave the fragments. </b><br/>
<p class="description" align="justify">Much of the signal for dREG comes from paused RNA polymerase. RNA polymerase pauses 30-60 bp downstream of the transcription start site. Due to this short RNA fragment length, paused reads in most PRO-seq libraries will sequence a substantial amount of adapter. This leads to poor mapping rates in full-length reads. Therefore, it is crucial to remove contaminating 3' adapters so that paused fragments will map to the reference genome properly.</p>
</li>

<li class="description"><b>Data represents unnormalized raw counts. </b><br/>
<p class="description" align="justify">dREG assumes that data represents the number of individual sequence tags that are located at each genomic position. For this reason, it is critical that input data is not normalized. The dREG server checks to ensure that input data is expressed as integers, and will return an error if this is not the case.</p>
</li>
</ul>
 
<p class="description"> Users can also use scripts generated in the Danko lab to create compatible bigWig files. Options for scripts at different starting points in the analysis are given below: </p>

<ul>
<li class="description"><b>Convert raw fastq files into bigWig</b>.<br/> 
<p class="description" align="justify">Our pipeline produces bigWig files that are compatible with dREG, and can be found at the following URL: <A target=_blank href="https://github.com/Danko-Lab/proseq_2.0">https://github.com/Danko-Lab/proseq_2.0</A>. Our PRO-seq pipeline takes single-end or pair-ended sequencing reads (fastq format) as input. The pipeline automates routine pre-processing and alignment steps, including pre-processing reads to remove the adapter sequences and trim based on base quality, and deduplicate the reads if UMI barcodes are used. Sequencing reads are mapped to a reference genome using BWA. Aligned BAM files are converted into bigWig format in which each read is represented by a single base.</p>
</li>

<li><b>Convert mapped reads in BAM files into bigWigs</b>.<br/>
<p class="description" align="justify">We provide a tool that converts mapped reads from a BAM file into bigWig files that are compatible with dREG. This tool is available here: <A target=_blank href="https://github.com/Danko-Lab/RunOnBamToBigWig">https://github.com/Danko-Lab/RunOnBamToBigWig</A>.</p> 
</li>
</ul>
 
<p class="description">Other considerations:</p> 
<ul>
<p class="description" style="justify"> The quality and quantity of the experimental data are major factors in determining how sensitive dREG will be in detecting TREs. We have found that dREG has a reasonable statistical power for discovering TREs with as few as ~40M uniquely mappable reads, and saturates detection of TREs in well-studied ENCODE cell lines with >80M reads. To increase the number of reads available for TRE discovery, we encourage users to merge biological replicates in order to improve statistical power prior to running dREG.</p> 

<p class="description" style="justify">We have found that visualizing aligned data in a genome browser prior (e.g., IGV or UCSC) to downstream analysis is a useful way to catch any data quality or alignment issues.</p>

</ul>
        </div>
      </div>
    </div>

<!---- OUTPUT PANEL -->

      <div role="tabpanel" class="tab-pane" id="output">
      <div class="row">
        <div class="col-sm-offset-1 col-sm-10 col-xs-12">

          <p class="description">
1) dREG run generates a compressed file including the <font color="green"> dREG results </font> as follows:
          </p>
<p class="description">&nbsp;</p>

          <table class="table">
              <tr>
                    <th>File name</th>
                    <th>Description</th>
              </tr>
              <tr>
                    <td>$PREFIX.dREG.infp.bed.gz</td>
                    <td>Informative positions with dREG scores predicted by the dREG model. Decompress it with 'gunzip' in Linux.</td>
              </tr>
              <tr>
                    <td>$PREFIX.dREG.peak.full.bed.gz</td>
                    <td>Significant peaks (FDR < 0.05) with dREG scores, p-values and center positions where the maximum dREG scores are located. Decompress it with 'gunzip' in Linux.</td>
              </tr>
              <tr>
                    <td>$PREFIX.dREG.peak.score.bed.gz</td>
                    <td>Significant peaks (FDR < 0.05) only with dREG scores. Decompress it with 'gunzip' in Linux.</td>
              </tr>

              <tr>
                    <td>$PREFIX.dREG.peak.prob.bed.gz</td>
                    <td>Significant peaks (FDR < 0.05) only with p-values. Decompress it with 'gunzip' in Linux.</td>
              </tr>

              <tr>
                    <td>$PREFIX.dREG.raw.peak.bed.gz</td>
                    <td>All raw peaks generated by dREG peak calling, including dREG scores, uncorrected p-values, center positions where the maximum are located in smoothed curves, center positions where the maximim are lcoated in original curve, centroid. Only available in the Web storage.</td>
              </tr>

              <tr>
                    <td>$PREFIX.tar.gz</td>
                    <td>Including above 5 files, can be decompressed by 'tar -xvzf' in Linux.</td>
             </tr>
            </table>
 
<div style="padding:20px;
border-style: solid;
border-width: 5;
border-color: #dadada;" data-expandable-box-container="true">
<figcaption>
<div style="padding-bottom:15px" id="Sec2">Box 1:<b> Brief description of key terms</b></div>
</figcaption>

<div class="suppress-bottom-margin add-top-margin">
<p><b>Informative position:</b>
Loci denoted as "informative positions" meet the following criteria: contain more than 3 reads in 100 bp interval on either strand, or more than 1 read in 1Kbp interval on both strands. Informative positions are used to predict the dREG scores for TRE (Transcription Regulatory Element) identification. </p>

<p><b>dREG score:</b>
Training and prediction is done using a Support Vector Regression model where a label of 1 indicates RNA polymerase II initialization or transciption through the informative position. The predicted values from the pre-trained model are called dREG scores. A dREG score close to 1 indicates that a position likely a TRE. 
</p>

<p><b>Peak p-value:</b>
We test 5 dREG scores around each candidate peak center using the NULL hypothesis that each point within this peak is drawn from the non-TRE distribution. This test estimates the statistical confidence of each candidate dREG peak. In the final result, FDR is applied to do multiple correction and only the peaks with adjusted p-value < 0.05 are reported.   
</p>


</div></div>

<br/>

<p class="description">
2) In the Web storage folder there are <font color="green">some files required by the WashU</font> genome browser:
</p>
<p class="description">&nbsp;</p>
          <table class="table">
              <tr>
                    <th>File name</th>                    <th>Description</th>              </tr>
              <tr>
                    <td>$PREFIX.dREG.infp.bw</td>
                    <td>The bigWig file converted from the bed file of informative positions ($PREFIX.dREG.infp.bed.gz).</td>
              </tr>
              <tr>
                    <td>$PREFIX.dREG.peak.score.bw</td>
                    <td>The bigWig file converted from the significant peaks (FDR < 0.05) with dREG scores ($PREFIX.dREG.peak.score.bed.gz).</td>
              </tr>
              <tr>
                    <td>$PREFIX.dREG.peak.prob.bw</td>
                    <td>The bigWig file converted from the significant peaks (FDR < 0.05) with p-values ($PREFIX.dREG.peak.prob.bed.gz).   </td>
              </tr>

              <tr>
                    <td>*.bed.gz.tbi</td>
                    <td> The index files generated from the corresponding bed files. Please ignore them if you download the results.</td>
              </tr>
         </table>

 <p class="description">
3) There are <font color="green">two log files </font> in the Web storage folder:</p>
<p class="description">&nbsp;</p>
        <table class="table">
              <tr>
                    <th>File name</th>                    <th>Description</th>              </tr>
              <tr>
                    <td>$PREFIX.dREG.log</td>
                    <td>Print the summary information after peak calling. If the bigWigs don't meet the requirements of dREG, the warning information will be outputted in this file.
                    </td>
              </tr>
              <tr>
                    <td>slurm-??????.out</td>
                    <td>The verbose logging output of dREG package.</td>
             </tr>
         </table>
         </div>
      </div>
    </div>

<!---- FAQ PANEL -->


      <div role="tabpanel" class="tab-pane" id="faq">
      <div class="row">
        <div class="col-sm-offset-1 col-sm-10 col-xs-12">

<p>dREG Gateway is online service that supports Web-based science through the execution of online computational experiments and the management of data. The items below are trying to  answer qustions from the users</p>

<p><b>Q: How should I prepare bigWig files for use with the dREG gateway?</b></p>
<p>A: Information about how to prepare files can be found  <A href="https://github.com/Danko-Lab/proseq2.0"> here </A>.</p>

<p><b>Q: How should I do when I meet the computational failure in the dREG gateway?</b></p>
<p>A: There are two types of error you may have, we explain how to identify your error and how to handle it <A href="https://dreg.dnasequence.org/pages/doc#failure"> here</A>.</p>

<p><b>Q: Which browser works well with the dREG gateway?</b></p>
<p>A: We have tested in the Firefox, Google Chrome and Safari so far. For IE (version 10 or 11) and some version of Safari, you maybe have trouble showing sequence data in WashU genome browser. For Safari users, please read next Q&A.</p>


<p><b>Q: What should the Safari users be aware of?</b></p>
<p>A: By default, Safari unzips a zip file automatically when you download it. However dREG results are compressed by the 'bgzip' command which is not compatiable with the Safari method. It would be probelmatic when you download dREG results. Please refer to <A href="https://octet.oberlin.edu/does-your-mac-unzip-zip-files-automatically/"> this link </A> to disable this feature in Safari and then download the compressed results from dREG gateway. </br>
Secondly, when you click the genome browser link, please use the Left-Click, don't use Right-Click menu and the menu option "open a new tab".
</p>

<p><b>Q: What types of enhancers and promoters can be identified using the dREG gateway?</b></p>
<p>A: As a general rule of thumb, high-quality datasets provide very similar groups of enhancers and promoters as ChIP-seq for H3K27ac.  This suggests that dREG identifies the location of all of the so-called 'active' class of enhancers and promoters.  </p>

<p><b>Q: Will the dREG gateway work with my data type?</b></p>
<p>A: The dREG gateway will work well with data collected by any run-on and sequencing method, including GRO-seq, PRO-seq, or ChRO-seq.  Other methods that map the location of RNA polymerase genome wide using alternative tools (for example, NET-seq) will most likely work well, but are not officially supported.</p>

<p><b>Q: Will the pre-trained models work using data from my species?</b></p>
<p>A: Models are currently available only in mammalian organisms.  The length and density of genes, which vary considerably between highly divergent species, affects the way that a transcribed promoter or enhancer looks.  For this reason, models can only be used in species.  We are working to create models in widely-used model organisms, including drosophila and C. elegans. </p>

<p><b>Q: How deeply do I need to sequence PRO-seq libraries?</b></p>
<p>A: Sensitivity is reasonable at ~40 million mapped reads and saturates at ~100 million mapped reads.  See our analysis here: <A href="http://www.nature.com/nmeth/journal/v12/n5/fig_tab/nmeth.3329_SF3.html">supplementary figure 3 in dREG paper</A>.</p>

<p><b>Q: How long do my data and results keep in the dREG gateway?</b></p>
<p>A: One month.</p>

<p><b>Q: How to I cite the dREG gateway?</b></p>
<p>A: Please cite one of our papers if you use dREG results in your publication:<BR/>
<p>A: Please cite one of our papers if you use dREG results in your publication:<BR/>
<A target="_blank" href="https://genome.cshlp.org/content/29/2/293.short">
(1) Wang, Z., Chu, T., Choate, L. A., & Danko, C. G. (2019). Identification of regulatory elements from nascent transcription using dREG. Genome research, 29(2), 293-303. </A></P>
<A target="_blank" href="http://www.nature.com/nmeth/journal/v12/n5/full/nmeth.3329.html">
(2) Danko, C. G., Hyland, S. L., Core, L. J., Martins, A. L., Waters, C. T., Lee, H. W., ... & Siepel, A. (2015). Identification of active transcriptional regulatory elements from GRO-seq data. Nature methods, 12(5), 433-438. </A></p>


<p><b>Q: Do I have to create account before using this service?</b></p>
<p>A: Yes, this system is supported by an NSF funded supercomputing resource known as <A title="XSEDE" href="http://www.xsede.org">XSEDE</A>, who regularly needs to report bulk usage statistics to NSF.  Nevertheless, data that you provide are completely safe.</p>

<p><b>Q: How do I know the status of the computational nodes? </b></p>
<p>A: Since we can't update this web site very often, the gateway status is updated <A target=_blank href="https://github.com/Danko-Lab/dREG/blob/master/gateway-update.md">here</A> on the dREG page based on the notifications of the XSEDE community. </p>

<p><b>Q: Who do I thank for the computing power? </b></p>
<p>A: This web-based tool is powered by <A title="SciGaP" href="http://www.scigap.org">SciGaP</A> and <A title="Apache Airavata"  href="http://airavata.apache.org/">Apache Airavata</A> and the GPU servers are supported by the <A title="XSEDE" href="http://www.xsede.org">XSEDE</A>.</p>
   
<p><b>Q: I have another question that is not on this FAQ.  How can I contact you?</b></p>
<p>A: Yes, please contact us with any questions! Zhong(zw355 at cornell.edu).  Charles(cgd24 at cornell.edu).</p>


   </div>
  </div>
</div>

<!---- OUTPUT PANEL -->

  </div><!-- /.content -->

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
