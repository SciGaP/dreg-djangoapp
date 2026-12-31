<div class="container">
  <div class="content">
    <div class="text-center">
      <h2 class="title top-space">BioSeq2Seq Documentation</h2>            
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
Select the BioSeq2Seq application on the Dashboard panel to create a data analysis for your data, as the following screenshot (Figure 2).
</p>
<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="dREG panel" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/BioSeq2Seq.panel.png" ></img></div>
<div style="clear:both;text-align:center;"><center>Figure 2: BioSeq2Seq dashboard</center></div>


          <p class="description" style="padding:16px">
         3 &nbsp;&nbsp;<b>Set experiment name</b><br>
Set "Experiment Name", and click "Add a description" to comment on the experimental setup page (optional). Choose the project that the experiment belongs to. By default, the "Default Project" is created and used.
          </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Experiment name" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/tftarget.expname.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 3: Start new BioSeq2Seq experiment</center></div>

          <p class="description" style="padding:16px">
         4 &nbsp;&nbsp;<b>Upload bigWig files</b><br>
There are two ways users may use to upload bigWigs.<BR>
(1) Click "Select files from storage" to choose existing files submitted for previous tasks, or <BR>
(2) click "Drop files here or browse" to upload new files from user's storage. Note that the bigWig files of run-on sequencing are strand-specific, and hence the ordering of bigWig files needs to be matched for plus and minus strands within each condition. Additionally, as tfTarget uses DESeq2 to model differential transcription and perform hypothesis testing, at least two replicates are required for each condition. </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Upload bigWigs" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/BioSeq2Seq.bigwig.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 4: Upload bigWig files</center></div>


          <p class="description" style="padding:16px">
         5 &nbsp;&nbsp;<b>Set computing parameters</b><br>
(1) Specify the genome assembly of bigWig files. Information of genome assemblies is required for defining gene bodies for quantifying their transcriptional activity and computing motif enrichment scores. Currently, only hg19, hg38, mm9 and mm10 are supported. If additional genome assemblies are needed, please submit a request to the admin. <BR>
(2) Specify the prefix of the output files. This can help distinguish results from multiple experiments. <BR>
(3) Specift the resolution of output files. Currently, only 128 bp are supported. <BR>
(4) Specift the type of downstream tasks, inclding HistoneModification, FunctionalElement, GeneExpression and TFBS. <BR>
         </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="tfTarget parameters" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/BioSeq2Seq.param.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 5: Set computing parameters</center></div>



          <p class="description" style="padding:16px">
         6 &nbsp;&nbsp;<b>Submit the job</b><br>
Once steps 1-5 are finished, proceed to "Save and launch". Input data and parameters will be submitted to the computing node of the XSEDE cluster via the dREG gateway server. Click the checkbox next to "Receive email notification of experiment status" if needed. dREG peak calling will be automatically performed on bigWigs merged for each condition. Upon launching, users will be directed to the "Experiments" page, shown in Fig. 4. A typical experiment usually finishes within 4 hrs. Users may view the progress by logging in and clicking the "Experiment" button on the left control panel at the dashboard.
</p>

          <p class="description" style="padding:16px">
         7 &nbsp;&nbsp;<b>Check the status</b><br>
Users may view the progress by logging in and clicking the "Experiments" button on the left control panel at the dashboard. All experiments submitted are listed on this page.
          </p>
<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Experiment browse" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/BioSeq2Seq.list.png"></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 6: Check the experiment status</center></div>

          <p class="description" style="padding:16px">
         8 &nbsp;&nbsp;<b>Check the results</b><br>
Once a job is completed, the user can click selected BioSeq2Seq experiment and the website will jump to Experiment Summary page. All parameters used to set up the experiment are listed on this page. The user can also access output files of BioSeq2Seq stored in the <B>ARCHIVE</B>. Just click the <B>ARCHIVE</B> to check any single result file. A compressed file, including input bigWigs file set, two task log files and all result files, is also provided for users. Click <B>Download Zip</B> button to download a compressed file. The downloaded file with the 'tar.gz' extension can be decompressed by the 'tar' command, the file with the 'gz' extension can be decompressed by the 'gunzip' command in Linux. 
</BR>
In <font color="RED">Safari</font>, it could be problematic because Safari tries to unzip the compressed results automatically using a non-compatible compress method. Please check <A href="https://octet.oberlin.edu/does-your-mac-unzip-zip-files-automatically/"> this link </A> to disable this feature.</p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:70%" alt="Experiment summary" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/BioSeq2Seq.archive.png"></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 7: BioSeq2Seq Archive</center></div>


         <p class="description" style="padding:16px">
        

        </div>
      </div>

    </div>


<!---- INPUT PANEL -->

      <div role="tabpanel" class="tab-pane" id="input">
      <div class="row">
        <div class="col-sm-offset-1 col-sm-10 col-xs-12">

<p class="description" align="justify">The input to BioSeq2Seq consists of two condictions' bigWig files which represent the position of RNA polymerase on the positive and negative strands. The sequence alignment and processing steps to make the input bigWig files can refer to the dREG service. </p>      

          <p class="description"> 1 &nbsp;<b>BioSeq2Seq parameter list</b></p>
 <p class="description"> &nbsp;&nbsp;Note: The users can use the default parameters. This list provides the deatails which could be useful for advance users.</p> 
          <table class="table">
              <tr>
                    <th width="30%">Parameter name</th>
                    <th>Description</th>
              </tr>
              <tr>
                    <td>Prefix for output file</td>
                    <td>This can help distinguish results from multiple experiments.</td>
              </tr>
              <tr>
                    <td>Reference genome</td>
                    <td>When BioSeq2Seq is used to predict histone modification signals, information from the reference genome can optionally be used to assist BioSeq2Seq in prediction. The user needs to select a reference genome that matches the input bigWig file. Default='None'.</td>
              </tr>
              <tr>
                    <td>Resolution</td>
                    <td>Default=128</td>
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
                    <td>job_XXX.slurm</td>
                    <td>The command used by the system to invoke BioSeq2Seq.</td>
              </tr>
              <tr>
                    <td>slurm-XXX.out</td>
                    <td>The execution log of this experiment.</td>
              </tr>
            </table>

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
