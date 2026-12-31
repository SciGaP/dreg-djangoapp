<div class="container">
  <div class="content">
    <div class="text-center">
      <h2 class="title top-space">BayesPrism Documentation</h2>            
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
The user needs to log in by clicking '<B>Log in</B>' link at the top-right corner of the page. Having an account provides a number of benefits, and is free and easy.
          </p>
<div style=" display: flex;justify-content: center"><img style="align-self: center;width:80%" alt="dREG login" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dreg.login.png" ></img></div>
<div style="clear:both;text-align:center;"><center>Figure 1: Login page</center></div>

      <p class="description" style="padding:16px">
         2 &nbsp;&nbsp;<b>Create a new experiment</b><br>
Select the BayesPrism application on the dashboard panel to create a data analysis for your data, as the following screenshot (Figure 2).
</p>
<div style=" display: flex;justify-content: center"><img style="align-self: center;width:90%" alt="dREG panel" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/dreg.panel.png" ></img></div>
<div style="clear:both;text-align:center;"><center>Figure 2: dREG dashboard</center></div>


          <p class="description" style="padding:16px">
         3 &nbsp;&nbsp;<b>Set experiment name</b><br>
Rename <b>Experiment Name</B>, and click <B>Add a description</B> to comment on the experimental setup (optional). Choose the project that the experiment belongs to. By default, the "Default Project" is created and used.
          </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:90%" alt="BayesPrism experiment name" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/ted.exname.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 3: Start new BayesPrism experiment</center></div>

          <p class="description" style="padding:16px">
         4 &nbsp;&nbsp;<b>Upload count matrix files</b><br>
The bayesPrism need two types of count matrix file: the bulk RNA-seq count matrix and the reference count matrix. Currently we implement multiple data import from the dfferent data source, such as tsv, xls, rds/dataframe, rds/suerat, h5ad. For details please check the input tab of this page.<BR> 

The gateway provides two ways to upload count matrix files for users. (1) Click "Select files from storage" to choose existing files submitted for previous tasks, or (2) click "Drop files here or browse" to upload new files from user's storage. <BR>
<B>Note</B>:<BR>
(1) Each row of count matrix indicates one unique gene id, so the count matrices should have same gene set in the bulk and in the reference. <BR>
(2) Count matrices can not be normalized<BR>
(3) At least 50 cells for each cell type are suggested.<BR></P>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:90%" alt="Upload count matrix files" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/ted.upload.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 4: Upload count matrix files</center></div>


          <p class="description" style="padding:16px">
         5 &nbsp;&nbsp;<b>Set computing parameters</b><br>
(1) Specify species for the gene removal in ribosomal, mitochondria, chrX, and chrY. For other species, the users need to remove these genes manually.<BR>
(2) Specify the cell type and tumor state for each cell sample in the reference count matrix using CSV format. 4 columns are defined: cell_id, cell_type, cell_subtype and tumor_state. The tumor state should be 0 (non-tumor) or 1(Tumor). <BR>
(3) Specify the prefix of the output files. This can help distinguish results from multiple experiments. <BR>
         </p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:90%" alt="BayesPrism parameters" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/ted.param_.png" ></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 5: Set computing parameters</center></div>



          <p class="description" style="padding:16px">
         6 &nbsp;&nbsp;<b>Submit the job</b><br>
Once steps 1-5 are finished, proceed to "save and launch". Input data and parameters will be submitted to the computing node of the XSEDE cluster via the dREG gateway server. Click the checkbox next to "Receive email notification of experiment status" if needed. 
 Upon launching, users will be directed to the "Experiments" page, shown in Fig. 4. A typical experiment usually finishes within 4 hrs. Users may view the progress by logging in and clicking the "Experiment button on the left control panel at the dashboard.
</p>

          <p class="description" style="padding:16px">
         7 &nbsp;&nbsp;<b>Check the status</b><br>
Users may view the progress by logging in and clicking the "Experiments" button on the left control panel at the dashboard. All experiments submitted are listed on this page.
          </p>
<div style=" display: flex;justify-content: center"><img style="align-self: center;width:90%" alt="BayesPrism experiment browse" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/ted.list.jpg"></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 6: Check the experiment status</center></div>

          <p class="description" style="padding:16px">
         8 &nbsp;&nbsp;<b>Check the results</b><br>
Once a job is completed, the user can click selected BayesPrism experiment and the website will jump to Experiment Summary page. All parameters used to set up the experiment are listed on this page. The user can also access output files of BayesPrism stored in the <B>ARCHIVE</B>. Just click the <B>ARCHIVE</B> to check any single result file. A compressed file, including input count matrix file set, two task log files and all result files, is also provided for users. Click <B>Download Zip</B> button to download a compressed file. The downloaded file with the 'tar.gz' extension can be decompressed by the 'tar' command, the file with the 'gz' extension can be decompressed by the 'gunzip' command in Linux. 
</BR>
In <font color="RED">Safari</font>, it could be problematic because Safari tries to unzip the compressed results automatically using a non-compatible compress method. Please check <A href="https://octet.oberlin.edu/does-your-mac-unzip-zip-files-automatically/"> this link </A> to disable this feature.</p>

<div style=" display: flex;justify-content: center"><img style="align-self: center;width:90%" alt="bayesPrism experiment archive" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/ted.archive.png"></img></div>
 <div style="clear:both;text-align:center;"><center>Figure 7: BayesPrism Archive</center></div>


         <p class="description" style="padding:16px">
        

        </div>
      </div>

    </div>


<!---- INPUT PANEL -->

      <div role="tabpanel" class="tab-pane" id="input">
      <div class="row">
        <div class="col-sm-offset-1 col-sm-10 col-xs-12">

<p class="description" align="justify">The input to BayesPrism consists of two count matrices which represent the read counts in bulk sample and in reference scRNA (or GEP). The count matrix file of scRNA or GEP can be exported from the single cell package, such as Seurat, CellRanger. Here we first explain the data format of count matrix used in BayesPrism.
</p>

          <p class="description"> 1 &nbsp;<b>Count Matrices</b></p>
<p class="description" align="justify"> 
Two count matrices represent a bulk gene expression and a single-cell reference (scRNA or GEP). Both are coded with <B><span style="color:#FFE600"> genes (rows) </span></B> by samples (columns). The columns indicate <B><span style="color:#EC008C"> the bulk individuals </span></B> in a bulk matrix and <b><span style="color:#FF5500">the single cells </span></b> in a single cell reference respectively. We demonstrate the data format in an R terminal as shown in <B>Figure 1</B>. It will help users understand the data format of a bulk matrix (<I>matBulk</i>) and a reference matrix (<I>matRef</I>). These two matrices can provide hyperlinks to the example input format here. In addition, the users should know:
</p>

 <p class="description"> &nbsp;(1) The bulk matrix and the reference matrix should use the same version of gene annotation.</p>
 <p class="description"> &nbsp;(2) Ideally, raw count should be used for bulk and scRNA-seq input if possible. There is no need to normalize by library size. If raw count is not available, TPM and RPKM can also be used. Log transformation or VST transformed count should be avoided.</p>
 <p class="description"> &nbsp;(3) In the reference matrix, it is recommended to use at least 50 cells for each cell state.</p>
                                                                                                                                                                <div style=" display: flex;justify-content: center"><img style="align-self: center;width:95%" alt="Data format of input variables" src="{{ URL::to('/') }}/themes/{{Session::get('theme')}}/assets/img/ted.input.format.jpg"></img></div>
<div style="clear:both;text-align:center;"><center><B>Figure 1</B>: data format in R</center></div>
<br/>
<br/>

<table  class="table" >
              <tr>
                    <th>Data Format</th>
                    <th>Used For</th>
                    <th>Description</th>
              </tr>
              <tr>
                    <td>TSV</td>
                    <td>Bulk,Reference</td> 
                    <td> A tab-separated values file contains read counts for <b><span style="color:#FFE600">each gene (as row) </span></b> in every sample (as column). Individual samples and cell samples are specified for the bulk matrix and the reference matrix respectively. BayesPrism requires TSV with row names and column names. BayesPrism takes the TSV header as column names and takes the first column as row names. </td> 
              </tr>

              <tr>
                    <td>XLS</td>
                    <td>Bulk,Reference</td>
                    <td> An Excel file contains read counts for  <b><span style="color:#FFE600"> each gene (as row) </span></b>in every sample (as column). BayesPrism taks the first row as sample (column) names and the first column as gene (row) names. </td> 
              </tr>
      
              <tr>
                    <td>RDS/dataframe</td>
                    <td>Bulk,Reference</td>
                    <td> This RDS file is an R data frame conatins read counts for  <b><span style="color:#FFE600"> each gene (as row) </span></b> in every sample (as column). BayesPrism requires the data frame should have row names (genes) and column names (samples).
</td> 
              </tr>
 
              <tr>
                    <td>RDS/sce</td>
                    <td>Reference</td>
                    <td> This RDS file contains a <b>SingleCellExperiment</B> object which repersents read counts for <b><span style="color:#FFE600"> each gene (as row) </span></b> in each sample (as column).</td>
              </tr>

               <tr>
                    <td>RDS/seurat</td>
                    <td>Reference</td>
                    <td> This RDS file contains a <B>Seurat</B> object which represents single-cell expression data for R. Each Seurat object revolves around a set of cells and consists of one or more Assay objects.</td>
              </tr>

               <tr>
                    <td>h5ad</td>
                    <td>Reference</td>
                    <td>Hierarchical Data Format version 5 (HDF5) is used to store both the expression values and associated annotations on the genes and cells in Python. H5AD format can be read into R as a SingleCellExperiment.</td>
               </tr>

          </table>                        

 <p class="description"> 2 &nbsp;<b>Cell profile</b></p>
 <p class="description"> If the reference matrix doen't contain the cell type and the tumor state for each cell, the users must provide a CSV file to indicate the cell type and tumor state for each cell. The CSV illustrated in <B>Figure 1</B> (cellprofile) have 4 columns: cell id, cell type, cell subtype, and tumor state ( 0 for normal or 1 for tumor ).</p> 

 <p class="description"> 3 &nbsp;<b> Species</b></p>
 <p class="description"> BayesPrism removes genes in ribosomal, mitochondria, chrX, and chrY before deconvolution. If the data is not for human and mouse, the users have to remove these genes manually.</p>

  <p class="description"> 4 &nbsp;<b> scRNA or GEP</b></p>
 <p class="description"> The reference matrix could represent scRNA data or GEP (Gene Expression Profile) data. GEP only support TSV, XLS, and RDS/datframe.</p>
        </div>
      </div>
    </div>

<!---- OUTPUT PANEL -->

      <div role="tabpanel" class="tab-pane" id="output">
      <div class="row">
        <div class="col-sm-offset-1 col-sm-10 col-xs-12">

          <p class="description"> 1 &nbsp;<b>BayesPrism output files</b></p>
<p class="description">BayesPrism generates a RDATA file ($PREFIX.rdata) for R users and a compressed file ($PREFIX.tar.gz) for Python users.</p>
<p class="description">R users can open RDATA file using "load" commmand easily. Python users need to extract multiple RDS files (see the following table) using the decommpresion command "tar -xvzf" on Linux</p> 

<p class="description"> Note: All files below are stored in the "ARCHIVE" directory.</p> 
         <table class="table">
              <tr>
                    <th>File name</th>
                    <th>Description</th>
              </tr>
              <tr>
                    <td>$PREFIX.rdata</td>
                    <td>This Rdata file contains the 'bp.res' object which can be explored by the 'str' command.</td>
              </tr>
              <tr>
                     <td>$PREFIX.tar.gz</td>
                     <td>The compressed file contains multiple RDS data which represent the items of the 'bp.res' object.</td>
              </tr>
              <tr>
                     <td>$plot.tar.gz</td>
                     <td>The compressed file contains all the plots that you may need. All plots are showed in the 4th part.</td>
	      </tr>
              <tr>
                     <td>$out.bk.vs.sc.pdf</td>
                     <td>The plot indicates the concordance of gene expression for different types of genes. Note this only works for human data. For other species, you are advised to make plots by yourself.</td>
         </table>
                                  
<p class="description"> 2 &nbsp; <B>Contents in $PREFIX.rdata</B></p> 
         <table class="table">
              <tr>
                    <th>Name</th>
                    <th>Description</th>
              </tr>
   <tr>
      <td colspan=2><font color="green">The input prism.</font></td>
   </tr>

   <tr>
   <td>bp@prism@phi_cellState@phi</td>
   <td>The expression matrix in the format of cell states(rows) by genes(columns).</td>
   </tr>
   <tr>
   <td>bp@prism@phi_cellType@phi</td>
   <td>The expression matrix in the format of cell types(rows) by genes(columns).</td>
   </tr>
   
   <tr>
   <td>bp@prism@map</td>
   <td>The information of all the cell types and cell states.</td>
   </tr>

   <tr>
   <td>bp@prism@mixture</td>
   <td>The mean count of gene expression in each bulk sample.</td>
   </tr>

   <tr>
   <td colspan=2><font color="green">The results of step2.</font></td>
   </tr>

   <tr>
   <td>bp@posterior.initial.cellState@Z</td>
   <td>The estimation of the mean of posterior read count for each cell state in each bulk sample.</td>
   </tr>
   
   <tr>
   <td>bp@posterior.initial.cellState@theta</td>
   <td>The initial estimation of fraction for all cell state in each bulk sample.</td>
   </tr>
   <tr>
   <td>bp@posterior.initial.cellState@theta.cv</td>
   <td>The coefficient of variation (CV) of cell state fraction.</td>
   </tr>
   
    <tr>
   <td colspan=2><font color="green">The results of step3.</font></td>
   </tr>

  <tr>
   <td>bp@posterior.initial.cellType@Z</td>
   <td>The estimation of the mean of posterior read count for each cell type in each bulk sample.</td>
   </tr>

   <tr>
   <td>bp@posterior.initial.cellType@theta</td>
   <td>The initial estimation of fraction for all cell type in each bulk sample.</td>
   </tr>


   <tr>
   <td>bp@posterior.initial.cellType@theta.cv</td>
   <td>The coefficient of variation (CV) of cell type fraction</td>
   </tr>


   <tr>
   <td colspan=2><font color="green">The updated reference ψ.</font></td>
   </tr>

   <tr>
   <td>bp@reference.update@psi_mal</td>
   <td>The gene expression profile of each tumor sample.</td>
   </tr>

   <tr>
   <td>bp@reference.update@psi_env</td>
   <td>The gene expression profile of each non-tumor sample.</td>
   </tr>

   <tr>
   <td colspan=2><font color="green">The results of step4.</font></td>
   </tr>

   <tr>
   <td>bp@posterior.theta_f@theta</td>
   <td>The final estimation of fraction for all cell type.</td>
   </tr>

   <tr>
   <td>bp@posterior.theta_f@theta.cv</td>
   <td>The coefficient of variation (CV) of cell type fraction.</td>
   </tr>

   <tr>
   <td><font color="green">bp@control_param</font></td>
   <td>The parameters to run BayesPrism.</td>
   </tr>
            </table>
 

<p class="description">
3 &nbsp;<B>Read RDS results in Python.</B> 
</p>
<p> Python users can use 'pyreadr' to read RDS file (https://stackoverflow.com/questions/40996175/loading-a-rds-file-in-pandas).</P>
<p> Here we briefly show how to read it in Python.</p>

<p style="padding:5px; background-color:hsl(0, 0%, 96.5%); font-size:110%">
import pyreadr<br>
<br>
result = pyreadr.read_r('bp.posterior.initial.cellType.theta.rds') <BR>
<br>
# Extract the pandas data frame. In the case of Rds there is only one object with None as key <BR>
df = result[None]  <BR>
</p>

<p class="description">
4 &nbsp;<B>Tutorial and downstream analysis, please click <A href="https://www.bayesprism.org/pages/tutorial_deconvolution"> this link </A>.</B>
</p>
 
         </div>
      </div>
    </div>


<!----FAQ PANEL -->


      <div role="tabpanel" class="tab-pane" id="faq">
      <div class="row">
        <div class="col-sm-offset-1 col-sm-10 col-xs-12">

<p>dREG Gateway is online service that supports Web-based science through the execution of online computational experiments and the management of data. The items below are trying to answer qustions from the users</p>

<p><b>Q: How should I prepare count matrix files for bayesPrism use with the dREG gateway?</b></p>
<p>A: The input to BayesPrism consists of two input matrices which represent the raw read count in bulk samples and the single-cell RNA-seq reference which can be supplied as either cell-by-gene raw count matrix (Reference Data Type=count matrix) or user-generated cell state-by-gene expression profile (Reference Data Type=GEP). Our gateway allows the count matrix or GEP describing the scRNA-seq reference to be exported from other single cell packages, such as Seurat and CellRanger. The details of the data format for the input matrices are described in the input tab of the documentation.</p>

<p><b>Q: How should I do when I meet the computational failure in the dREG gateway?</b></p>
<p>A: Firstly, please make sure that the input data meet the requirements, which you can found in the input tab of the documentation.</p>
<p>Here are some common causes of computational failure.</p>
<p>(1). Wrong file format. For details, please check the input tab of this page.</p>
<p>(2). Reverse rows and columns when submitting a count matrix file. BayesPrism needs two count matrixes, both of which are coded with genes(rows) by samples(columns).</p>
<p>(3). The data you submit cannot be calculated by BayesPrism. Here are some requirements. a) Each row of the count matrix indicates one unique gene id, so the count matrices should have the same gene set in the bulk and the reference. b) Count matrices are not normalizable. c) At least 50 reads for each cell type are suggested. d) It is recommended that at least one non-tumor sample be included in the cell profile.</p>
<p><b>Q: Which browser works well with the dREG gateway?</b></p>
<p>A: We have tested in the Firefox, Google Chrome and Safari so far. For IE (version 10 or 11) and some version of Safari, you maybe have trouble showing sequence data in WashU genome browser. For Safari users, please read next Q&A.</p>


<p><b>Q: What should the Safari users be aware of?</b></p>
<p>A: By default, Safari unzips a zip file automatically when you download it. However dREG results are compressed by the 'bgzip' command which is not compatiable with the Safari method. It would be probelmatic when you download dREG results. Please refer to <A href="https://octet.oberlin.edu/does-your-mac-unzip-zip-files-automatically/"> this link </A> to disable this feature in Safari and then download the compressed results from dREG gateway. </br>
Secondly, when you click the genome browser link, please use the Left-Click, don't use Right-Click menu and the menu option "open a new tab".
</p>



<p><b>Q: How long do my data and results keep in the dREG gateway?</b></p>
<p>A: One month.</p>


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
