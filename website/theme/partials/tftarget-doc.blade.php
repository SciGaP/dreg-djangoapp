<div class="container">
  <div class="content">
    <div class="text-center">
      <h2 class="title top-space">tfTarget Documentation</h2>            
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
Select the tfTarget application on the Dashboard panel to create a data analysis for your data, as the following screenshot (Figure 2).
</p>
<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="dREG panel" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dreg.panel.png" ></img></div>
<div style="clear:both;text-align:center;"><center>Figure 2: dREG dashboard</center></div>


          <p class="description" style="padding:16px">
         3 &nbsp;&nbsp;<b>Set experiment name</b><br>
Set "Experiment Name", and click "Add a description" to comment on the experimental setup page (optional). Choose the project that the experiment belongs to. By default, the "Default Project" is created and used.
          </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Experiment name" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/tftarget.expname.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 3: Start new tfTarget experiment</center></div>

          <p class="description" style="padding:16px">
         4 &nbsp;&nbsp;<b>Upload bigWig files</b><br>
There are two ways users may use to upload bigWigs.<BR>
(1) Click "Select files from storage" to choose existing files submitted for previous tasks, or <BR>
(2) click "Drop files here or browse" to upload new files from user's storage. Note that the bigWig files of run-on sequencing are strand-specific, and hence the ordering of bigWig files needs to be matched for plus and minus strands within each condition. Additionally, as tfTarget uses DESeq2 to model differential transcription and perform hypothesis testing, at least two replicates are required for each condition. </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Upload bigWigs" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/tftarget.bigwig.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 4: Upload bigWig files</center></div>


          <p class="description" style="padding:16px">
         5 &nbsp;&nbsp;<b>Set computing parameters</b><br>
(1) Specify the genome assembly of bigWig files. Information of genome assemblies is required for defining gene bodies for quantifying their transcriptional activity and computing motif enrichment scores. Currently, only hg19, hg38 and mm10 are supported. If additional genome assemblies are needed, please submit a request to the admin. <BR>
(2) Specify the parameters for defining differentially transcribed TREs, genes, motif enrichment analysis, and the TF-TRE-gene network (Optional). Advanced users may refer to the flowchart of tfTarget and the input tab of this web page for the details of customizing parameters. <BR>
(3) Specify the prefix of the output files. This can help distinguish results from multiple experiments. 
         </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="tfTarget parameters" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/tftarget.param.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 5: Set computing parameters</center></div>



          <p class="description" style="padding:16px">
         6 &nbsp;&nbsp;<b>Submit the job</b><br>
Once steps 1-5 are finished, proceed to "Save and launch". Input data and parameters will be submitted to the computing node of the XSEDE cluster via the dREG gateway server. Click the checkbox next to "Receive email notification of experiment status" if needed. dREG peak calling will be automatically performed on bigWigs merged for each condition. Upon launching, users will be directed to the "Experiments" page, shown in Fig. 4. A typical experiment usually finishes within 4 hrs. Users may view the progress by logging in and clicking the "Experiment" button on the left control panel at the dashboard.
</p>

          <p class="description" style="padding:16px">
         7 &nbsp;&nbsp;<b>Check the status</b><br>
Users may view the progress by logging in and clicking the "Experiments" button on the left control panel at the dashboard. All experiments submitted are listed on this page.
          </p>
<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Experiment browse" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/tftarget.list.png"></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 6: Check the experiment status</center></div>

          <p class="description" style="padding:16px">
         8 &nbsp;&nbsp;<b>Check the results</b><br>
Once a job is completed, the user can click selected tfTarget experiment and the website will jump to Experiment Summary page. All parameters used to set up the experiment are listed on this page. The user can also access output files of tfTarget stored in the <B>ARCHIVE</B>. Just click the <B>ARCHIVE</B> to check any single result file. A compressed file, including input bigWigs file set, two task log files and all result files, is also provided for users. Click <B>Download Zip</B> button to download a compressed file. The downloaded file with the 'tar.gz' extension can be decompressed by the 'tar' command, the file with the 'gz' extension can be decompressed by the 'gunzip' command in Linux. 
</BR>
In <font color="RED">Safari</font>, it could be problematic because Safari tries to unzip the compressed results automatically using a non-compatible compress method. Please check <A href="https://octet.oberlin.edu/does-your-mac-unzip-zip-files-automatically/"> this link </A> to disable this feature.</p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Experiment summary" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/tftarget.archive.png"></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 7: tfTarget Archive</center></div>


         <p class="description" style="padding:16px">
        

        </div>
      </div>

    </div>


<!---- INPUT PANEL -->

      <div role="tabpanel" class="tab-pane" id="input">
      <div class="row">
        <div class="col-sm-offset-1 col-sm-10 col-xs-12">

<p class="description" align="justify">The input to tfTarget consists of two condictions' bigWig files which represent the position of RNA polymerase on the positive and negative strands. The sequence alignment and processing steps to make the input bigWig files can refer to the dREG service. tfTarget employs DEseq2 to detect the differential expression genes, so it requires at least 2 bigWigs for each condiction, treatment vs non-treatment, or query vs control, namely, each condition has at least 4 input files( 2 plus-strand bigWig files and 2 minus-trand bigWig files). </p>      

          <p class="description"> 1 &nbsp;<b>tfTarget parameter list</b></p>
 <p class="description"> &nbsp;&nbsp;Note: The users can use the default parameters. This list provides the deatails which could be useful for advance users.</p> 
          <table class="table">
              <tr>
                    <th width="30%">Parameter name</th>
                    <th>Description</th>
              </tr>
              <tr>
                    <td>P value cutoff for differentially transcribed TREs</td>
                    <td>Adjusted p value cutoff below which indicates
differentially transcribed TREs. Used to
define differentially transcribed TREs
between two conditions. Default=0.01.</td>
              </tr>
              <tr>
                    <td>P value cutoff for unchanged TREs</td>
                    <td>Adjusted p value cutoff above which indicates
TREs that are not significantly changed
between query and control. Used to define the
background TREs for motif enrichment
analysis. Default=0.1</td>
              </tr>
              <tr>
                    <td>GC subsampling cycles</td>
                    <td>The number of GC-subsampling cycles of
motif enrichment tests to run. Higher
numbers yield more robust estimates.
Default=2.</td>
             </tr>
             <tr>
                   <td>mTH</td>
                   <td>Threshold over which the TF motif is defined
as significantly different from the HMM
background. A Higher value yields a more
stringent set with fewer number of enriched
motifs. A value between 6 to 8 is usually a
reasonable choice. Default=7.</td>
             </tr>
             <tr>
                  <td>FDR cutoff</td>
                  <td> The cutoff of the median of p values from
multiple GC-subsampled runs, above which
defines significantly enriched motifs.
Default=0.01.</td>
             </tr>
             <tr>
                  <td>Distance cutoff</td>
                  <td> The distance cutoff (in units of base pairs) for
associating TRE to the transcriptional start
site of annotated genes. Default=50000.</td>
            </tr>
            <tr>
                  <td> Closest N genes </td>
                 <td>Input the value to report only the first nth closest genes to the TRE. Default is 2. Set it
to 0 to report all genes within the distance
cutoff defined by the “dist” parameter.</td>
             </tr>
            <tr>  
                 <td>P-value cutoff for significantly differentially  transcribed genes</td>
                 <td> Input the cutoff value to report genes that are only significantly differentially transcribed 1)
with an adjusted p value lower than the cutoff
specified, and 2) in the same direction as the
regulator TRE. Default is 0.05. Set to 1 to
report all genes regardless of significance in
differential transcription.</td>
            </tr>
          </table>                        
        </div>
      </div>
    </div>

<!---- OUTPUT PANEL -->

      <div role="tabpanel" class="tab-pane" id="output">
      <div class="row">
        <div class="col-sm-offset-1 col-sm-10 col-xs-12">

          <p class="description"> 1 &nbsp;<b>tfTarget output list</b></p>
 <p class="description"> &nbsp;&nbsp;Note: All files below are stored in the "ARCHIVE" directory.</p> 
          <table class="table">
              <tr>
                    <th>File name</th>
                    <th>Description</th>
              </tr>


              <tr>
                    <td>$PREFIX.query.minus.bw</td>
                    <td>Merged BigWig files (minus strand) of the query condition group.</td>
              </tr>
              <tr>
                    <td>$PREFIX.query.plus.bw</td>
                    <td>Merged BigWig files (plus strand) of the query condition group.</td>
              </tr>
              <tr>
                    <td>$PREFIX.control.minus.bw</td>
                    <td>Merged BigWig files (minus strand) of the control condition group.</td>
              </tr>

              <tr>
                    <td>$PREFIX.control.plus.bw</td>
                    <td>Merged BigWig files (plus strand) of the control condition group.</td>
              </tr>

              <tr>
                    <td>$PREFIX.control.dREG.peak.score.bed.gz</td>
                    <td>dREG peak calls of the control group.</td>
              </tr>

              <tr>
                    <td>$PREFIX.query.dREG.peak.score.bed.gz</td>
                    <td>dREG peak calls of the query group.</td>
             </tr>

             <tr>
                    <td>$PREFIX.merged.dREG.bed </td>     
                    <td>Unified dREG peak regions merged across peaks identified in two conditions.</td> 
            </tr>
 
             <tr>
                    <td>$PREFIX_pval.upBd_0.01_pval.lowBd_0.1_mTH_7_rep_2_fdr_ 0.01_down.cor.heatmap.pdf </td>     
                    <td>The heatmap of motif clustering for TF motifs enriched in TREs down-regulated in the query condition</td> 
            </tr>

            <tr>
                    <td>$PREFIX_pval.upBd_0.01_pval.lowBd_0.1_mTH_7_rep_2_fdr_ 0.01_down.motif.pdf </td>
                    <td>The dot plot of TF motifs enriched in TREs down-regulated in the query condition. </td>
            </tr>   
            <tr>
                    <td>$PREFIX_pval.upBd_0.01_pval.lowBd_0.1_mTH_7_rep_2_fdr_ 0.01_up.cor.heatmap.pdf </td>
                    <td>The heatmap of motif clustering for TF motifs enriched in TREs up-regulated in the query condition</td>
            </tr>
            <tr>
                    <td>$PREFIX_pval.upBd_0.01_pval.lowBd_0.1_mTH_7_rep_2_fdr_ 0.01_up.motif.pdf </td>
                    <td>The dot plot of TF motifs enriched in TREs up-regulated in the query condition. </td>                 
            </tr>
            <tr> 
                    <td> $PREFIX.deseq.gene.deseq.txt </td>
                    <td> DESeq2 statistics of each annotated gene.</td>
            </tr>
            <tr>
                    <td> $PREFIX.deseq.TRE.deseq.txt </td>
                    <td>DESeq2 statistics of each dREG region.</td>
           </tr>
           <tr>
                    <td> $PREFIX.mapTF.pdf_dist_50000_closest.N_2_gene.pval_0.05.T F.TRE.gene.txt </td>
                    <td>A table listing the putative target genes for each TF enriched in differentially transcribed dREG regions, and their associated TRE.  </td>
           </tr>               

            </table>
 

<p class="description">
2 &nbsp;<B>Interpret the results.</B> 
</p>

(1) Access the list of differentially transcribed TREs from the <font color="green">$PREFIX.deseq.TRE.deseq.txt</font> text file. Each line is a TRE generated by merging dREG regions across two conditions.<BR>
<BR>

(2) Access the list of differentially transcribed genes from the <font color="green">$PREFIX.deseq.gene.deseq.txt</font> text file. Each line is an annotated gene defined by the user's genomic assembly, while the statistics correspond to the DESeq2 outputs for transcription levels summarized over gene bodies. We use gene bodies as the surrogate for measuring transcription level. This avoids the complication of reads from the pausing site surrounding the promoters, and hence more accurately quantifies the amount of transcript being synthesized. Rows with all NA values are genes excluded from DESeq2 runs due to short gene length (<= 1kb). <BR>
<BR>

(3) Access the TF motifs enriched in each condition from the <font color="green"> motif.pdf </font>files (Below).<BR>
<BR>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="TF motifs enriched in each condiction" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/tftarget.motif.png"></img></div>

(4) Access the clustering of TF motifs from <font color="green">cor.heatmap.pdf</font>. As motifs of TFs are highly redundant, it is often difficult to distinguish motifs within the same family of TFs. When interpreting the motif enrichment in motif.pdf files, users need to take the motif redundancy into consideration, i.e. it is always safer to say one or more motifs in a particular family of TFs (cluster) are enriched (Below).<BR>
<BR>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="clustering of TF motifs" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/tftarget.heat.png"></img></div>

(5) Access the mapping between TF-TRE-target genes from the <font color="green">TF.TRE.gene.txt</font> file. The results are subjected to the cutoffs defined by the parameters in the intructions panel. Similar to the step above, motif redundancy also needs to be taken into consideration when interpreting the result.<BR>
<BR>
</p>

 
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
